<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1Aspect extends \Google\Model
{
  protected $aspectSourceType = GoogleCloudDataplexV1AspectSource::class;
  protected $aspectSourceDataType = '';
  
  public $aspectType;
  
  public $createTime;
  
  public $data;
  
  public $path;
  
  public $updateTime;

  
  public function setAspectSource(GoogleCloudDataplexV1AspectSource $aspectSource)
  {
    $this->aspectSource = $aspectSource;
  }
  
  public function getAspectSource()
  {
    return $this->aspectSource;
  }
  
  public function setAspectType($aspectType)
  {
    $this->aspectType = $aspectType;
  }
  
  public function getAspectType()
  {
    return $this->aspectType;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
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


class_alias(GoogleCloudDataplexV1Aspect::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1Aspect');
