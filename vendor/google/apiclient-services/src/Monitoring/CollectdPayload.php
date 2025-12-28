<?php


namespace Google\Service\Monitoring;

class CollectdPayload extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $endTime;
  protected $metadataType = TypedValue::class;
  protected $metadataDataType = 'map';
  
  public $plugin;
  
  public $pluginInstance;
  
  public $startTime;
  
  public $type;
  
  public $typeInstance;
  protected $valuesType = CollectdValue::class;
  protected $valuesDataType = 'array';

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setPlugin($plugin)
  {
    $this->plugin = $plugin;
  }
  
  public function getPlugin()
  {
    return $this->plugin;
  }
  
  public function setPluginInstance($pluginInstance)
  {
    $this->pluginInstance = $pluginInstance;
  }
  
  public function getPluginInstance()
  {
    return $this->pluginInstance;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setTypeInstance($typeInstance)
  {
    $this->typeInstance = $typeInstance;
  }
  
  public function getTypeInstance()
  {
    return $this->typeInstance;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(CollectdPayload::class, 'Google_Service_Monitoring_CollectdPayload');
