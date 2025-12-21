<?php


namespace Google\Service\PubsubLite;

class Subscription extends \Google\Model
{
  protected $deliveryConfigType = DeliveryConfig::class;
  protected $deliveryConfigDataType = '';
  protected $exportConfigType = ExportConfig::class;
  protected $exportConfigDataType = '';
  
  public $name;
  
  public $topic;

  
  public function setDeliveryConfig(DeliveryConfig $deliveryConfig)
  {
    $this->deliveryConfig = $deliveryConfig;
  }
  
  public function getDeliveryConfig()
  {
    return $this->deliveryConfig;
  }
  
  public function setExportConfig(ExportConfig $exportConfig)
  {
    $this->exportConfig = $exportConfig;
  }
  
  public function getExportConfig()
  {
    return $this->exportConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTopic($topic)
  {
    $this->topic = $topic;
  }
  
  public function getTopic()
  {
    return $this->topic;
  }
}


class_alias(Subscription::class, 'Google_Service_PubsubLite_Subscription');
