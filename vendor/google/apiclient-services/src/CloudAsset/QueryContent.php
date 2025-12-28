<?php


namespace Google\Service\CloudAsset;

class QueryContent extends \Google\Model
{
  protected $iamPolicyAnalysisQueryType = IamPolicyAnalysisQuery::class;
  protected $iamPolicyAnalysisQueryDataType = '';

  
  public function setIamPolicyAnalysisQuery(IamPolicyAnalysisQuery $iamPolicyAnalysisQuery)
  {
    $this->iamPolicyAnalysisQuery = $iamPolicyAnalysisQuery;
  }
  
  public function getIamPolicyAnalysisQuery()
  {
    return $this->iamPolicyAnalysisQuery;
  }
}


class_alias(QueryContent::class, 'Google_Service_CloudAsset_QueryContent');
