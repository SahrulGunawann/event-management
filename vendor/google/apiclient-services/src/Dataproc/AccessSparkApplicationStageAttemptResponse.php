<?php


namespace Google\Service\Dataproc;

class AccessSparkApplicationStageAttemptResponse extends \Google\Model
{
  protected $stageDataType = StageData::class;
  protected $stageDataDataType = '';

  
  public function setStageData(StageData $stageData)
  {
    $this->stageData = $stageData;
  }
  
  public function getStageData()
  {
    return $this->stageData;
  }
}


class_alias(AccessSparkApplicationStageAttemptResponse::class, 'Google_Service_Dataproc_AccessSparkApplicationStageAttemptResponse');
