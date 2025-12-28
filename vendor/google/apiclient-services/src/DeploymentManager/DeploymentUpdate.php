<?php


namespace Google\Service\DeploymentManager;

class DeploymentUpdate extends \Google\Collection
{
  protected $collection_key = 'labels';
  
  public $description;
  protected $labelsType = DeploymentUpdateLabelEntry::class;
  protected $labelsDataType = 'array';
  
  public $manifest;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setManifest($manifest)
  {
    $this->manifest = $manifest;
  }
  
  public function getManifest()
  {
    return $this->manifest;
  }
}


class_alias(DeploymentUpdate::class, 'Google_Service_DeploymentManager_DeploymentUpdate');
