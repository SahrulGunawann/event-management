<?php


namespace Google\Service\CloudSearch;

class RewrittenQueries extends \Google\Collection
{
  protected $collection_key = 'rewrittenQueries';
  protected $rewrittenQueriesType = RewrittenQuery::class;
  protected $rewrittenQueriesDataType = 'array';
  
  public $selectedQueryIndex;

  
  public function setRewrittenQueries($rewrittenQueries)
  {
    $this->rewrittenQueries = $rewrittenQueries;
  }
  
  public function getRewrittenQueries()
  {
    return $this->rewrittenQueries;
  }
  
  public function setSelectedQueryIndex($selectedQueryIndex)
  {
    $this->selectedQueryIndex = $selectedQueryIndex;
  }
  
  public function getSelectedQueryIndex()
  {
    return $this->selectedQueryIndex;
  }
}


class_alias(RewrittenQueries::class, 'Google_Service_CloudSearch_RewrittenQueries');
