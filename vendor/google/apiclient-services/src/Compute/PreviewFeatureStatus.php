<?php


namespace Google\Service\Compute;

class PreviewFeatureStatus extends \Google\Model
{
  
  public $description;
  
  public $helpLink;
  protected $releaseStatusType = PreviewFeatureStatusReleaseStatus::class;
  protected $releaseStatusDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setHelpLink($helpLink)
  {
    $this->helpLink = $helpLink;
  }
  
  public function getHelpLink()
  {
    return $this->helpLink;
  }
  
  public function setReleaseStatus(PreviewFeatureStatusReleaseStatus $releaseStatus)
  {
    $this->releaseStatus = $releaseStatus;
  }
  
  public function getReleaseStatus()
  {
    return $this->releaseStatus;
  }
}


class_alias(PreviewFeatureStatus::class, 'Google_Service_Compute_PreviewFeatureStatus');
