<?php


namespace Google\Service\CloudComposer;

class ComposerWorkload extends \Google\Model
{
  
  public const TYPE_COMPOSER_WORKLOAD_TYPE_UNSPECIFIED = 'COMPOSER_WORKLOAD_TYPE_UNSPECIFIED';
  
  public const TYPE_CELERY_WORKER = 'CELERY_WORKER';
  
  public const TYPE_KUBERNETES_WORKER = 'KUBERNETES_WORKER';
  
  public const TYPE_KUBERNETES_OPERATOR_POD = 'KUBERNETES_OPERATOR_POD';
  
  public const TYPE_SCHEDULER = 'SCHEDULER';
  
  public const TYPE_DAG_PROCESSOR = 'DAG_PROCESSOR';
  
  public const TYPE_TRIGGERER = 'TRIGGERER';
  
  public const TYPE_WEB_SERVER = 'WEB_SERVER';
  
  public const TYPE_REDIS = 'REDIS';
  
  public $name;
  protected $statusType = ComposerWorkloadStatus::class;
  protected $statusDataType = '';
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStatus(ComposerWorkloadStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ComposerWorkload::class, 'Google_Service_CloudComposer_ComposerWorkload');
