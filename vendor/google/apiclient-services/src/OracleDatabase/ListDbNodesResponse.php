<?php


namespace Google\Service\OracleDatabase;

class ListDbNodesResponse extends \Google\Collection
{
  protected $collection_key = 'dbNodes';
  protected $dbNodesType = DbNode::class;
  protected $dbNodesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDbNodes($dbNodes)
  {
    $this->dbNodes = $dbNodes;
  }
  
  public function getDbNodes()
  {
    return $this->dbNodes;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListDbNodesResponse::class, 'Google_Service_OracleDatabase_ListDbNodesResponse');
