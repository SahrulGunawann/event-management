<?php


namespace Google\Service\Spanner;

class CommitStats extends \Google\Model
{
  
  public $mutationCount;

  
  public function setMutationCount($mutationCount)
  {
    $this->mutationCount = $mutationCount;
  }
  
  public function getMutationCount()
  {
    return $this->mutationCount;
  }
}


class_alias(CommitStats::class, 'Google_Service_Spanner_CommitStats');
