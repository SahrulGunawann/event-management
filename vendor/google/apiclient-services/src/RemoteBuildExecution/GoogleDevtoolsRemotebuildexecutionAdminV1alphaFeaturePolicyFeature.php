<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature extends \Google\Collection
{
  protected $collection_key = 'allowedValues';
  public $allowedValues;
  public $policy;

  public function setAllowedValues($allowedValues)
  {
    $this->allowedValues = $allowedValues;
  }
  public function getAllowedValues()
  {
    return $this->allowedValues;
  }
  public function setPolicy($policy)
  {
    $this->policy = $policy;
  }
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature');
