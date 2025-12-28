<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityProfileScoringConfig extends \Google\Model
{
  
  public $description;
  
  public $scorePath;
  
  public $title;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setScorePath($scorePath)
  {
    $this->scorePath = $scorePath;
  }
  
  public function getScorePath()
  {
    return $this->scorePath;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudApigeeV1SecurityProfileScoringConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityProfileScoringConfig');
