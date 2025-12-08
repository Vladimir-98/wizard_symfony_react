<?php

namespace App\DataFixtures;

use App\Entity\Entity;
use App\Entity\TestOrder;
use App\Entity\TestCategory;
use App\Entity\TestOrderPeople;
use App\Entity\EntityFieldSetting;
use App\Helper\DoctrineBuilder\Builder;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;

class WizardFixtures extends Fixture implements FixtureGroupInterface
{

    /**
     * php bin/console doctrine:fixtures:load
     * @return string[]
     */
    public static function getGroups(): array
    {
        return ['wizard'];
    }

    public function load(ObjectManager $manager): void
    {
        $categoryNames = ['Alpha', 'Beta', 'Gamma', 'Delta', 'Epsilon'];
        $personNames = ['Ivan', 'Petr', 'Anna', 'Olga', 'Sergey', 'Maria', 'Dmitry', 'Elena'];

        $categories = [];

        $baseTime = strtotime('-6 months');

        foreach ($categoryNames as $name) {
            $date = (new \DateTimeImmutable())->setTimestamp($baseTime);
            $category = new TestCategory();
            $category->setName($name);
            $category->setCreatedAt($date);
            $manager->persist($category);
            $categories[] = $category;

            $baseTime += rand(1, 5) * 24 * 3600;
        }

        $baseTime = strtotime('-6 months');
        for ($i = 1; $i <= 50; $i++) {
            $orderDate = (new \DateTimeImmutable())->setTimestamp($baseTime);

            $order = new TestOrder();
            $order->setName("Order #$i");
            $order->setOrderSum($i);
            $order->setCreatedAt($orderDate);
            $order->setTestCategory($categories[array_rand($categories)]);
            $manager->persist($order);

            $baseTime += rand(1, 3) * 24 * 3600;

            $peopleCount = rand(1, 100);
            for ($j = 0; $j < $peopleCount; $j++) {
                $personDate = $orderDate->add(new \DateInterval('P' . rand(0, 1) . 'D'));

                $person = new TestOrderPeople();
                $person->setName(rand(0, 4) === 0 ? null : $personNames[array_rand($personNames)]);
                $person->setPeopleSum($j);
                $person->setCreatedAt($personDate);
                $person->setOrders($order);
                $manager->persist($person);
            }
        }

        $manager->persist(
            (new Entity())
                ->setName('testOrder')
                ->setNamespace(TestOrder::class)
                ->setIsWizard(true)
        );

        // Operators
        $operators = [
            [Builder::EQUALS, Builder::TEXT, 'равно'],
            [Builder::NOT_EQUALS, Builder::TEXT, 'не равно'],
            [Builder::CONTAINS, Builder::TEXT, 'поиск'],
            [Builder::IS_NULL, Builder::TEXT, 'null'],
            [Builder::NOT_NULL, Builder::TEXT, 'not null'],

            [Builder::EQUALS, Builder::NUMBER, 'равно'],
            [Builder::NOT_EQUALS, Builder::NUMBER, 'не равно'],
            [Builder::LTE, Builder::NUMBER, 'меньше или равно'],
            [Builder::GTE, Builder::NUMBER, 'больше или равно'],
            [Builder::IS_NULL, Builder::NUMBER, 'null'],
            [Builder::NOT_NULL, Builder::NUMBER, 'not null'],

            [Builder::EQUALS, Builder::BOOLEAN, 'равно'],

            [Builder::BETWEEN, Builder::DATE, 'между'],
            [Builder::LTE, Builder::DATE, 'меньше или равно'],
            [Builder::GTE, Builder::DATE, 'больше или равно'],

            [Builder::CURR_WEEK, Builder::DATE, 'текущая неделя'],
            [Builder::PREV_WEEK, Builder::DATE, 'предыдущая неделя'],
            [Builder::CURR_MONTH, Builder::DATE, 'текущий месяц'],
            [Builder::PREV_MONTH, Builder::DATE, 'предыдущий месяц'],
            [Builder::CURR_QUARTET, Builder::DATE, 'текущий квартал'],
            [Builder::PREV_QUARTET, Builder::DATE, 'предыдущий квартал'],
            [Builder::CURR_YEAR, Builder::DATE, 'текущий год'],
            [Builder::PREV_YEAR, Builder::DATE, 'предыдущий год'],
            [Builder::RELATIVE_DAYS, Builder::DATE, 'Последние N дней'],

            [Builder::SUM, Builder::CHART_SELECT, 'сумма'],
            [Builder::MIN, Builder::CHART_SELECT, 'минимальное'],
            [Builder::MAX, Builder::CHART_SELECT, 'максимальное'],
            [Builder::COUNT, Builder::CHART_SELECT, 'количество'],
        ];

        foreach ($operators as [$value, $type, $label]) {
            $setting = new EntityFieldSetting();
            $setting->setCategory(Builder::CATEGORY_OPERATOR)
                ->setValue($value)
                ->setType($type)
                ->setLabel($label);

            $manager->persist($setting);
        }

        // Types
        $types = [
            [Builder::COND, Builder::COND, 'Условие'],
            [Builder::GROUP_BY, Builder::GROUP_BY, 'Группировка'],
            [Builder::DISTINCT, Builder::DISTINCT, 'Уникальность'],
            [Builder::CHART_NAME, Builder::CHART_NAME, 'Поле имя *'],
            [Builder::GROUP_COND, Builder::GROUP_COND, 'Группа условий'],
            [Builder::CHART_SELECT, Builder::CHART_SELECT, 'Поле выбора *'],
        ];

        foreach ($types as [$value, $type, $label]) {
            $setting = new EntityFieldSetting();
            $setting->setCategory(Builder::CATEGORY_TYPE)
                ->setValue($value)
                ->setType($type)
                ->setLabel($label);

            $manager->persist($setting);
        }

        // Values
        $values = [
            [1, Builder::BOOLEAN, 'Да'],
            [0, Builder::BOOLEAN, 'Нет'],
            [Builder::PERCENT, Builder::CHART_SELECT, 'Процент'],
            [Builder::NUMBER, Builder::CHART_SELECT, 'Количество'],
        ];

        foreach ($values as [$value, $type, $label]) {
            $setting = new EntityFieldSetting();
            $setting->setCategory(Builder::CATEGORY_VALUE)
                ->setValue($value)
                ->setType($type)
                ->setLabel($label);

            $manager->persist($setting);
        }

        // Logics
        $logics = [
            [Builder::_AND, Builder::_AND, 'и'],
            [Builder::_OR, Builder::_OR, 'или'],
        ];

        foreach ($logics as [$value, $type, $label]) {
            $setting = new EntityFieldSetting();
            $setting->setCategory(Builder::CATEGORY_LOGIC)
                ->setValue($value)
                ->setType($type)
                ->setLabel($label);

            $manager->persist($setting);
        }

        $manager->flush();
    }
}
