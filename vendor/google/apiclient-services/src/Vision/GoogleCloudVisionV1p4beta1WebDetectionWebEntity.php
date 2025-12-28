<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1WebDetectionWebEntity extends \Google\Model
{
  
  public $description;
  
  public $entityId;
  
  public $score;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudVisionV1p4beta1WebDetectionWebEntity::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1WebDetectionWebEntity');
