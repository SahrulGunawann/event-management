<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1alphaOrgPolicyViolationsPreviewResourceCounts extends \Google\Model
{
  
  public $compliant;
  
  public $errors;
  
  public $noncompliant;
  
  public $scanned;
  
  public $unenforced;

  
  public function setCompliant($compliant)
  {
    $this->compliant = $compliant;
  }
  
  public function getCompliant()
  {
    return $this->compliant;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setNoncompliant($noncompliant)
  {
    $this->noncompliant = $noncompliant;
  }
  
  public function getNoncompliant()
  {
    return $this->noncompliant;
  }
  
  public function setScanned($scanned)
  {
    $this->scanned = $scanned;
  }
  
  public function getScanned()
  {
    return $this->scanned;
  }
  
  public function setUnenforced($unenforced)
  {
    $this->unenforced = $unenforced;
  }
  
  public function getUnenforced()
  {
    return $this->unenforced;
  }
}


class_alias(GoogleCloudPolicysimulatorV1alphaOrgPolicyViolationsPreviewResourceCounts::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1alphaOrgPolicyViolationsPreviewResourceCounts');
