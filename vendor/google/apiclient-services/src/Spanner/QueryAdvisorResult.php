<?php


namespace Google\Service\Spanner;

class QueryAdvisorResult extends \Google\Collection
{
  protected $collection_key = 'indexAdvice';
  protected $indexAdviceType = IndexAdvice::class;
  protected $indexAdviceDataType = 'array';

  
  public function setIndexAdvice($indexAdvice)
  {
    $this->indexAdvice = $indexAdvice;
  }
  
  public function getIndexAdvice()
  {
    return $this->indexAdvice;
  }
}


class_alias(QueryAdvisorResult::class, 'Google_Service_Spanner_QueryAdvisorResult');
