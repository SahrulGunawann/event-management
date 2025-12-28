<?php


namespace Google\Service\BinaryAuthorization;

class PodResult extends \Google\Collection
{
  
  public const VERDICT_POD_VERDICT_UNSPECIFIED = 'POD_VERDICT_UNSPECIFIED';
  
  public const VERDICT_CONFORMANT = 'CONFORMANT';
  
  public const VERDICT_NON_CONFORMANT = 'NON_CONFORMANT';
  
  public const VERDICT_ERROR = 'ERROR';
  protected $collection_key = 'imageResults';
  protected $imageResultsType = ImageResult::class;
  protected $imageResultsDataType = 'array';
  
  public $kubernetesNamespace;
  
  public $kubernetesServiceAccount;
  
  public $podName;
  
  public $verdict;

  
  public function setImageResults($imageResults)
  {
    $this->imageResults = $imageResults;
  }
  
  public function getImageResults()
  {
    return $this->imageResults;
  }
  
  public function setKubernetesNamespace($kubernetesNamespace)
  {
    $this->kubernetesNamespace = $kubernetesNamespace;
  }
  
  public function getKubernetesNamespace()
  {
    return $this->kubernetesNamespace;
  }
  
  public function setKubernetesServiceAccount($kubernetesServiceAccount)
  {
    $this->kubernetesServiceAccount = $kubernetesServiceAccount;
  }
  
  public function getKubernetesServiceAccount()
  {
    return $this->kubernetesServiceAccount;
  }
  
  public function setPodName($podName)
  {
    $this->podName = $podName;
  }
  
  public function getPodName()
  {
    return $this->podName;
  }
  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(PodResult::class, 'Google_Service_BinaryAuthorization_PodResult');
