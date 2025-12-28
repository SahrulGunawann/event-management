<?php


namespace Google\Service\CCAIPlatform;

class PscSetting extends \Google\Collection
{
  protected $collection_key = 'producerProjectIds';
  
  public $allowedConsumerProjectIds;
  
  public $producerProjectIds;

  
  public function setAllowedConsumerProjectIds($allowedConsumerProjectIds)
  {
    $this->allowedConsumerProjectIds = $allowedConsumerProjectIds;
  }
  
  public function getAllowedConsumerProjectIds()
  {
    return $this->allowedConsumerProjectIds;
  }
  
  public function setProducerProjectIds($producerProjectIds)
  {
    $this->producerProjectIds = $producerProjectIds;
  }
  
  public function getProducerProjectIds()
  {
    return $this->producerProjectIds;
  }
}


class_alias(PscSetting::class, 'Google_Service_CCAIPlatform_PscSetting');
