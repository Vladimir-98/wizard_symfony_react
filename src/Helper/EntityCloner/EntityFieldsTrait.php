<?php


namespace App\Helper\EntityCloner;

use App\Entity\Entity;
use App\Entity\EntityField;
use App\Repository\EntityRepository;
use Doctrine\Inflector\InflectorFactory;
use Doctrine\Common\Collections\Collection;

trait EntityFieldsTrait
{
    private array $metaData = [];

    /**
     * @param string $entity
     * @param bool $withId
     * @return void
     */
    private function setMetaData(string $entity, bool $withId = false): void
    {
        $fields = $oneToOne = $oneToMany = $manyToOne = $manyToMany = [];

        try {
            $meta = $this->em->getClassMetadata($entity);

            $reflection = new \ReflectionClass($entity);

            foreach ($meta->fieldMappings as $field => $mapping) {

                if ($field === 'id' && !$withId) continue;

                $camel = str_replace(' ', '', ucwords(str_replace('_', ' ', $field)));

                $getter = 'get' . $camel;
                $is = str_starts_with(lcfirst($camel), 'is') ? lcfirst($camel) : false;
                $setter = 'set' . $camel;

                $fields[$field] = [
                    'type' => $mapping['type'],
                    'fieldName' => $mapping['fieldName'],
                    'columnName' => $mapping['columnName'] ?? null,
                    'getter' => $reflection->hasMethod($getter) ? $getter : false,
                    'is' => $reflection->hasMethod($is) ? $is : false,
                    'setter' => $reflection->hasMethod($setter) ? $setter : false,
                ];
            }

            foreach ($meta->associationMappings as $field => $mapping) {

                $camel = str_replace(' ', '', ucwords(str_replace('_', ' ', $field)));

                $inflector = InflectorFactory::create()->build();
                $singular = $inflector->singularize($camel);
                $subAdd = 'add' . $singular;

                $add = 'add' . $camel;
                $getter = 'get' . $camel;
                $setter = 'set' . $camel;

                $nameTypes = [1 => 'OneToOne', 2 => 'ManyToOne', 4 => 'OneToMany', 8 => 'ManyToMany'];
                $data = [
                    'fieldName' => $mapping['fieldName'],
                    'columnName' => null,
                    'type' => $nameTypes[$mapping['type']] ?? $mapping['type'],
                    'targetEntity' => $mapping['targetEntity'],
                    'get' => $reflection->hasMethod($getter) ? $getter : false,
                    'set' => $reflection->hasMethod($setter) ? $setter : false,
                    'add' => $reflection->hasMethod($add) ? $add : ($reflection->hasMethod($subAdd) ? $subAdd : false),
                ];

                /** 1 → OneToOne, 2 → ManyToOne, 4 → OneToMany, 8 → ManyToMany*/
                switch ($mapping['type']) {
                    case 1:
                        $oneToOne[$field] = $data;
                        break;
                    case 2:
                        $manyToOne[$field] = $data;
                        break;
                    case 4:
                        $oneToMany[$field] = $data;
                        break;
                    case 8:
                        $manyToMany[$field] = $data;
                        break;
                }
            }
        } catch (\Exception $e) {
            self::log('', 'entity-fields-trait', [
                'line' => $e->getLine(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
            ]);
        } finally {

            $this->metaData = [
                'fields' => $fields,
                'oneToOne' => $oneToOne,
                'manyToOne' => $manyToOne,
                'oneToMany' => $oneToMany,
                'manyToMany' => $manyToMany,
            ];
        }
    }

    /**
     * @return array
     */
    protected function getMetaData(): array
    {
        return $this->metaData;
    }

    protected function saveEntityFields(Entity $entity): void
    {
        $this->setMetaData($entity->getNamespace(), true);

        $allFields = array_merge(...array_values($this->getMetaData()));

        try {
            foreach ($allFields as $field => $data) {

                $adder = !empty($data['add']) ? $data['add'] : null;
                $getter = !empty($data['getter']) ? $data['getter'] : null;
                $setter = !empty($data['setter']) ? $data['setter'] : (!empty($data['set']) ? $data['set'] : null);

                $label = strtolower(
                    str_replace(
                        '_',
                        ' ',
                        preg_replace('/([A-Z])/', '_$1', $data['fieldName'])
                    )
                );

                $entityField = (new EntityField())
                    ->setEntity($entity)
                    ->setLabelEn($label)
                    ->setLabelRu($label)
                    ->setType($data['type'])
                    ->setFieldName($data['fieldName'])
                    ->setColumnName($data['columnName'])
                    ->setTargetEntity($data['targetEntity'] ?? null)
                    ->setSetter($setter)
                    ->setGetter($getter)
                    ->setHasIs($data['is'] ?? false)
                    ->setAdder($adder);

                $entity->addField($entityField);

                $this->em->persist($entityField);

            }

            $this->em->flush();

        } catch (\Exception $e) {
            self::log('', 'entity-fields-trait', [
                'line' => $e->getLine(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
            ]);
        }
    }

    /**
     * @param Collection $entityFields
     */
    protected function saveRelatedEntityFields(Collection $entityFields): void
    {
        /** @var EntityRepository $entityRep */
        $entityRep = $this->em->getRepository(Entity::class);

        foreach ($entityFields as $entityField) {

            if (!class_exists($targetClass = $entityField->getTargetEntity())) continue;

            if (!$targetEntity = $entityRep->findOneBy(['namespace' => $targetClass])) {

                $targetEntity = new Entity();

                $targetEntity
                    ->setName($entityField->getFieldName())
                    ->setNamespace($entityField->getTargetEntity());

                $this->em->persist($targetEntity);
                $this->em->flush();

                $this->saveEntityFields($targetEntity);
            }
        }
    }
}
