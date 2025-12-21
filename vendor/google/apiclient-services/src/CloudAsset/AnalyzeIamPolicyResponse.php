<?php


namespace Google\Service\CloudAsset;

class AnalyzeIamPolicyResponse extends \Google\Collection
{
  protected $collection_key = 'serviceAccountImpersonationAnalysis';
  
  public $fullyExplored;
  protected $mainAnalysisType = IamPolicyAnalysis::class;
  protected $mainAnalysisDataType = '';
  protected $serviceAccountImpersonationAnalysisType = IamPolicyAnalysis::class;
  protected $serviceAccountImpersonationAnalysisDataType = 'array';

  
  public function setFullyExplored($fullyExplored)
  {
    $this->fullyExplored = $fullyExplored;
  }
  
  public function getFullyExplored()
  {
    return $this->fullyExplored;
  }
  
  public function setMainAnalysis(IamPolicyAnalysis $mainAnalysis)
  {
    $this->mainAnalysis = $mainAnalysis;
  }
  
  public function getMainAnalysis()
  {
    return $this->mainAnalysis;
  }
  
  public function setServiceAccountImpersonationAnalysis($serviceAccountImpersonationAnalysis)
  {
    $this->serviceAccountImpersonationAnalysis = $serviceAccountImpersonationAnalysis;
  }
  
  public function getServiceAccountImpersonationAnalysis()
  {
    return $this->serviceAccountImpersonationAnalysis;
  }
}


class_alias(AnalyzeIamPolicyResponse::class, 'Google_Service_CloudAsset_AnalyzeIamPolicyResponse');
