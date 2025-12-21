<?php


namespace Google\Service\CloudDeploy;

class CloudRunConfig extends \Google\Collection
{
  protected $collection_key = 'stableRevisionTags';
  
  public $automaticTrafficControl;
  
  public $canaryRevisionTags;
  
  public $priorRevisionTags;
  
  public $stableRevisionTags;

  
  public function setAutomaticTrafficControl($automaticTrafficControl)
  {
    $this->automaticTrafficControl = $automaticTrafficControl;
  }
  
  public function getAutomaticTrafficControl()
  {
    return $this->automaticTrafficControl;
  }
  
  public function setCanaryRevisionTags($canaryRevisionTags)
  {
    $this->canaryRevisionTags = $canaryRevisionTags;
  }
  
  public function getCanaryRevisionTags()
  {
    return $this->canaryRevisionTags;
  }
  
  public function setPriorRevisionTags($priorRevisionTags)
  {
    $this->priorRevisionTags = $priorRevisionTags;
  }
  
  public function getPriorRevisionTags()
  {
    return $this->priorRevisionTags;
  }
  
  public function setStableRevisionTags($stableRevisionTags)
  {
    $this->stableRevisionTags = $stableRevisionTags;
  }
  
  public function getStableRevisionTags()
  {
    return $this->stableRevisionTags;
  }
}


class_alias(CloudRunConfig::class, 'Google_Service_CloudDeploy_CloudRunConfig');
