<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewSync extends \Google\Model
{
  
  public $createTime;
  protected $finalStatusType = GoogleRpcStatus::class;
  protected $finalStatusDataType = '';
  
  public $name;
  protected $runTimeType = GoogleTypeInterval::class;
  protected $runTimeDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  protected $syncSummaryType = GoogleCloudAiplatformV1FeatureViewSyncSyncSummary::class;
  protected $syncSummaryDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFinalStatus(GoogleRpcStatus $finalStatus)
  {
    $this->finalStatus = $finalStatus;
  }
  
  public function getFinalStatus()
  {
    return $this->finalStatus;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRunTime(GoogleTypeInterval $runTime)
  {
    $this->runTime = $runTime;
  }
  
  public function getRunTime()
  {
    return $this->runTime;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSyncSummary(GoogleCloudAiplatformV1FeatureViewSyncSyncSummary $syncSummary)
  {
    $this->syncSummary = $syncSummary;
  }
  
  public function getSyncSummary()
  {
    return $this->syncSummary;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewSync::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewSync');
