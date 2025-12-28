<?php


namespace Google\Service\Apigee;

class EdgeConfigstoreBundleBadBundle extends \Google\Collection
{
  protected $collection_key = 'violations';
  protected $violationsType = EdgeConfigstoreBundleBadBundleViolation::class;
  protected $violationsDataType = 'array';

  
  public function setViolations($violations)
  {
    $this->violations = $violations;
  }
  
  public function getViolations()
  {
    return $this->violations;
  }
}


class_alias(EdgeConfigstoreBundleBadBundle::class, 'Google_Service_Apigee_EdgeConfigstoreBundleBadBundle');
