<?php


namespace Google\Service\Dataproc;

class AccessSessionSparkApplicationStageAttemptResponse extends \Google\Model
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


class_alias(AccessSessionSparkApplicationStageAttemptResponse::class, 'Google_Service_Dataproc_AccessSessionSparkApplicationStageAttemptResponse');
