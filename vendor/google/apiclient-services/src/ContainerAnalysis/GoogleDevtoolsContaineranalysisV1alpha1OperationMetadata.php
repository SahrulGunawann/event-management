<?php


namespace Google\Service\ContainerAnalysis;

class GoogleDevtoolsContaineranalysisV1alpha1OperationMetadata extends \Google\Model
{
  
  public $createTime;
  
  public $endTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
}


class_alias(GoogleDevtoolsContaineranalysisV1alpha1OperationMetadata::class, 'Google_Service_ContainerAnalysis_GoogleDevtoolsContaineranalysisV1alpha1OperationMetadata');
