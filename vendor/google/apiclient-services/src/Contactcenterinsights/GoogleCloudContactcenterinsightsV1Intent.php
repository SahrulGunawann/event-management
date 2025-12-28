<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1Intent extends \Google\Model
{
  
  public $displayName;
  
  public $id;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1Intent::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1Intent');
