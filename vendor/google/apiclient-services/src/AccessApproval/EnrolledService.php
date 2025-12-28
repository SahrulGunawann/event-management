<?php


namespace Google\Service\AccessApproval;

class EnrolledService extends \Google\Model
{
  
  public const ENROLLMENT_LEVEL_ENROLLMENT_LEVEL_UNSPECIFIED = 'ENROLLMENT_LEVEL_UNSPECIFIED';
  
  public const ENROLLMENT_LEVEL_BLOCK_ALL = 'BLOCK_ALL';
  
  public $cloudProduct;
  
  public $enrollmentLevel;

  
  public function setCloudProduct($cloudProduct)
  {
    $this->cloudProduct = $cloudProduct;
  }
  
  public function getCloudProduct()
  {
    return $this->cloudProduct;
  }
  
  public function setEnrollmentLevel($enrollmentLevel)
  {
    $this->enrollmentLevel = $enrollmentLevel;
  }
  
  public function getEnrollmentLevel()
  {
    return $this->enrollmentLevel;
  }
}


class_alias(EnrolledService::class, 'Google_Service_AccessApproval_EnrolledService');
