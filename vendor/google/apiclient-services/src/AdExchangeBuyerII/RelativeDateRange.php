<?php


namespace Google\Service\AdExchangeBuyerII;

class RelativeDateRange extends \Google\Model
{
  
  public $durationDays;
  
  public $offsetDays;

  
  public function setDurationDays($durationDays)
  {
    $this->durationDays = $durationDays;
  }
  
  public function getDurationDays()
  {
    return $this->durationDays;
  }
  
  public function setOffsetDays($offsetDays)
  {
    $this->offsetDays = $offsetDays;
  }
  
  public function getOffsetDays()
  {
    return $this->offsetDays;
  }
}


class_alias(RelativeDateRange::class, 'Google_Service_AdExchangeBuyerII_RelativeDateRange');
