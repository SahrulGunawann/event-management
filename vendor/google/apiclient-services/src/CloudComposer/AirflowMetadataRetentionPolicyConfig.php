<?php


namespace Google\Service\CloudComposer;

class AirflowMetadataRetentionPolicyConfig extends \Google\Model
{
  
  public const RETENTION_MODE_RETENTION_MODE_UNSPECIFIED = 'RETENTION_MODE_UNSPECIFIED';
  
  public const RETENTION_MODE_RETENTION_MODE_ENABLED = 'RETENTION_MODE_ENABLED';
  
  public const RETENTION_MODE_RETENTION_MODE_DISABLED = 'RETENTION_MODE_DISABLED';
  
  public $retentionDays;
  
  public $retentionMode;

  
  public function setRetentionDays($retentionDays)
  {
    $this->retentionDays = $retentionDays;
  }
  
  public function getRetentionDays()
  {
    return $this->retentionDays;
  }
  
  public function setRetentionMode($retentionMode)
  {
    $this->retentionMode = $retentionMode;
  }
  
  public function getRetentionMode()
  {
    return $this->retentionMode;
  }
}


class_alias(AirflowMetadataRetentionPolicyConfig::class, 'Google_Service_CloudComposer_AirflowMetadataRetentionPolicyConfig');
