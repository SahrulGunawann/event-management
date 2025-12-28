<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1FieldConstraints extends \Google\Model
{
  protected $numericRangeConstraintType = GoogleChromePolicyVersionsV1NumericRangeConstraint::class;
  protected $numericRangeConstraintDataType = '';
  protected $uploadedFileConstraintsType = GoogleChromePolicyVersionsV1UploadedFileConstraints::class;
  protected $uploadedFileConstraintsDataType = '';

  
  public function setNumericRangeConstraint(GoogleChromePolicyVersionsV1NumericRangeConstraint $numericRangeConstraint)
  {
    $this->numericRangeConstraint = $numericRangeConstraint;
  }
  
  public function getNumericRangeConstraint()
  {
    return $this->numericRangeConstraint;
  }
  
  public function setUploadedFileConstraints(GoogleChromePolicyVersionsV1UploadedFileConstraints $uploadedFileConstraints)
  {
    $this->uploadedFileConstraints = $uploadedFileConstraints;
  }
  
  public function getUploadedFileConstraints()
  {
    return $this->uploadedFileConstraints;
  }
}


class_alias(GoogleChromePolicyVersionsV1FieldConstraints::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1FieldConstraints');
