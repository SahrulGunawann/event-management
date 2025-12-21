<?php


namespace Google\Service\BigQueryDataTransfer;

class EventDrivenSchedule extends \Google\Model
{
  
  public $pubsubSubscription;

  
  public function setPubsubSubscription($pubsubSubscription)
  {
    $this->pubsubSubscription = $pubsubSubscription;
  }
  
  public function getPubsubSubscription()
  {
    return $this->pubsubSubscription;
  }
}


class_alias(EventDrivenSchedule::class, 'Google_Service_BigQueryDataTransfer_EventDrivenSchedule');
