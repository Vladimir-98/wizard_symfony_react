<?php


namespace App\API\Wizard;

use App\API\BaseResponse;

class ChartResponse extends BaseResponse
{
    /**
     * @var Chart
     */
    private Chart $chart;

    public function __construct($chart, bool $status = true, string $message = '')
    {
        $this->chart = $chart;
        parent::__construct($status, $message);
    }

    /**
     * @return Chart
     */
    public function getChart(): Chart
    {
        return $this->chart;
    }
}
