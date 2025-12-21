<?php


namespace Google\Service\Datastore;

class CommitResponse extends \Google\Collection
{
  protected $collection_key = 'mutationResults';
  
  public $commitTime;
  
  public $indexUpdates;
  protected $mutationResultsType = MutationResult::class;
  protected $mutationResultsDataType = 'array';

  
  public function setCommitTime($commitTime)
  {
    $this->commitTime = $commitTime;
  }
  
  public function getCommitTime()
  {
    return $this->commitTime;
  }
  
  public function setIndexUpdates($indexUpdates)
  {
    $this->indexUpdates = $indexUpdates;
  }
  
  public function getIndexUpdates()
  {
    return $this->indexUpdates;
  }
  
  public function setMutationResults($mutationResults)
  {
    $this->mutationResults = $mutationResults;
  }
  
  public function getMutationResults()
  {
    return $this->mutationResults;
  }
}


class_alias(CommitResponse::class, 'Google_Service_Datastore_CommitResponse');
