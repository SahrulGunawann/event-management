<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Container extends \Google\Collection
{
  protected $collection_key = 'labels';
  
  public $createTime;
  
  public $imageId;
  protected $labelsType = GoogleCloudSecuritycenterV2Label::class;
  protected $labelsDataType = 'array';
  
  public $name;
  
  public $uri;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setImageId($imageId)
  {
    $this->imageId = $imageId;
  }
  
  public function getImageId()
  {
    return $this->imageId;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudSecuritycenterV2Container::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Container');
