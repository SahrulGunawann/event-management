<?php


namespace Google\Service\Bigquery;

class SkewSource extends \Google\Model
{
  
  public $stageId;

  
  public function setStageId($stageId)
  {
    $this->stageId = $stageId;
  }
  
  public function getStageId()
  {
    return $this->stageId;
  }
}


class_alias(SkewSource::class, 'Google_Service_Bigquery_SkewSource');
