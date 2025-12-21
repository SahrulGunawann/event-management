<?php


namespace Google\Service\CloudSearch;

class RewrittenQuery extends \Google\Model
{
  
  public $rewrittenQuery;
  public $score;
  
  public $sortBy;

  
  public function setRewrittenQuery($rewrittenQuery)
  {
    $this->rewrittenQuery = $rewrittenQuery;
  }
  
  public function getRewrittenQuery()
  {
    return $this->rewrittenQuery;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
  
  public function setSortBy($sortBy)
  {
    $this->sortBy = $sortBy;
  }
  
  public function getSortBy()
  {
    return $this->sortBy;
  }
}


class_alias(RewrittenQuery::class, 'Google_Service_CloudSearch_RewrittenQuery');
