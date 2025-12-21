<?php


namespace Google\Service\Iam;

class LintPolicyResponse extends \Google\Collection
{
  protected $collection_key = 'lintResults';
  protected $lintResultsType = LintResult::class;
  protected $lintResultsDataType = 'array';
  public $lintResults;

  
  public function setLintResults($lintResults)
  {
    $this->lintResults = $lintResults;
  }
  
  public function getLintResults()
  {
    return $this->lintResults;
  }
}


class_alias(LintPolicyResponse::class, 'Google_Service_Iam_LintPolicyResponse');
