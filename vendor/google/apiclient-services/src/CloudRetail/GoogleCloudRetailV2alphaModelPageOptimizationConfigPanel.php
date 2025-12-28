<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaModelPageOptimizationConfigPanel extends \Google\Collection
{
  protected $collection_key = 'candidates';
  protected $candidatesType = GoogleCloudRetailV2alphaModelPageOptimizationConfigCandidate::class;
  protected $candidatesDataType = 'array';
  protected $defaultCandidateType = GoogleCloudRetailV2alphaModelPageOptimizationConfigCandidate::class;
  protected $defaultCandidateDataType = '';
  
  public $displayName;

  
  public function setCandidates($candidates)
  {
    $this->candidates = $candidates;
  }
  
  public function getCandidates()
  {
    return $this->candidates;
  }
  
  public function setDefaultCandidate(GoogleCloudRetailV2alphaModelPageOptimizationConfigCandidate $defaultCandidate)
  {
    $this->defaultCandidate = $defaultCandidate;
  }
  
  public function getDefaultCandidate()
  {
    return $this->defaultCandidate;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(GoogleCloudRetailV2alphaModelPageOptimizationConfigPanel::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaModelPageOptimizationConfigPanel');
