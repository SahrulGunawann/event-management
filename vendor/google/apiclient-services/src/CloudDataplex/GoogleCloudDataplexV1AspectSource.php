<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AspectSource extends \Google\Model
{
  
  public $createTime;
  
  public $dataVersion;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataVersion($dataVersion)
  {
    $this->dataVersion = $dataVersion;
  }
  
  public function getDataVersion()
  {
    return $this->dataVersion;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudDataplexV1AspectSource::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AspectSource');
