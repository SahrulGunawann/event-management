<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Pod extends \Google\Collection
{
  protected $collection_key = 'labels';
  protected $containersType = GoogleCloudSecuritycenterV2Container::class;
  protected $containersDataType = 'array';
  protected $labelsType = GoogleCloudSecuritycenterV2Label::class;
  protected $labelsDataType = 'array';
  
  public $name;
  
  public $ns;

  
  public function setContainers($containers)
  {
    $this->containers = $containers;
  }
  
  public function getContainers()
  {
    return $this->containers;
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
  
  public function setNs($ns)
  {
    $this->ns = $ns;
  }
  
  public function getNs()
  {
    return $this->ns;
  }
}


class_alias(GoogleCloudSecuritycenterV2Pod::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Pod');
