<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionRaiInfoDetectedLabelsEntity extends \Google\Model
{
  protected $boundingBoxType = CloudAiLargeModelsVisionRaiInfoDetectedLabelsBoundingBox::class;
  protected $boundingBoxDataType = '';
  
  public $description;
  
  public $iouScore;
  
  public $mid;
  
  public $score;

  
  public function setBoundingBox(CloudAiLargeModelsVisionRaiInfoDetectedLabelsBoundingBox $boundingBox)
  {
    $this->boundingBox = $boundingBox;
  }
  
  public function getBoundingBox()
  {
    return $this->boundingBox;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setIouScore($iouScore)
  {
    $this->iouScore = $iouScore;
  }
  
  public function getIouScore()
  {
    return $this->iouScore;
  }
  
  public function setMid($mid)
  {
    $this->mid = $mid;
  }
  
  public function getMid()
  {
    return $this->mid;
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


class_alias(CloudAiLargeModelsVisionRaiInfoDetectedLabelsEntity::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionRaiInfoDetectedLabelsEntity');
