<?php

namespace App\Date\ExplodeDateRange;

abstract class AbstractExplodeDateRange
{
    private $firstDate = null;

    private $endDate = null;

    abstract public static function explodeDate($date);

    public function startDate()
    {
        return $this->firstDate;
    }

    public function endDate()
    {
        return $this->endDate;
    }

    public function setStartDate($date)
    {
        $this->firstDate = $date;

        return $this;
    }

    public function setEndDate($date)
    {
        $this->endDate = $date;

        return $this;
    }

    public function getDates()
    {
        return [
            $this->firstDate,
            $this->endDate,
        ];
    }
}
