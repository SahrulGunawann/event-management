<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1Row extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $partitionKey;
  protected $valuesType = GoogleCloudChannelV1ReportValue::class;
  protected $valuesDataType = 'array';

  
  public function setPartitionKey($partitionKey)
  {
    $this->partitionKey = $partitionKey;
  }
  
  public function getPartitionKey()
  {
    return $this->partitionKey;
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


class_alias(GoogleCloudChannelV1Row::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1Row');
