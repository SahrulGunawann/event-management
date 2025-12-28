<?php


namespace Google\Service\Reseller;

class ResellernotifyResource extends \Google\Model
{
  
  public $topicName;

  
  public function setTopicName($topicName)
  {
    $this->topicName = $topicName;
  }
  
  public function getTopicName()
  {
    return $this->topicName;
  }
}


class_alias(ResellernotifyResource::class, 'Google_Service_Reseller_ResellernotifyResource');
