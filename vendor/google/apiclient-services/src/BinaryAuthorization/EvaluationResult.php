<?php


namespace Google\Service\BinaryAuthorization;

class EvaluationResult extends \Google\Model
{
  
  public const VERDICT_CHECK_VERDICT_UNSPECIFIED = 'CHECK_VERDICT_UNSPECIFIED';
  
  public const VERDICT_CONFORMANT = 'CONFORMANT';
  
  public const VERDICT_NON_CONFORMANT = 'NON_CONFORMANT';
  
  public const VERDICT_ERROR = 'ERROR';
  
  public $verdict;

  
  public function setVerdict($verdict)
  {
    $this->verdict = $verdict;
  }
  
  public function getVerdict()
  {
    return $this->verdict;
  }
}


class_alias(EvaluationResult::class, 'Google_Service_BinaryAuthorization_EvaluationResult');
