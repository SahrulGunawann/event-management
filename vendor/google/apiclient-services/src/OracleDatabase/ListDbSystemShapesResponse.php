<?php


namespace Google\Service\OracleDatabase;

class ListDbSystemShapesResponse extends \Google\Collection
{
  protected $collection_key = 'dbSystemShapes';
  protected $dbSystemShapesType = DbSystemShape::class;
  protected $dbSystemShapesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDbSystemShapes($dbSystemShapes)
  {
    $this->dbSystemShapes = $dbSystemShapes;
  }
  
  public function getDbSystemShapes()
  {
    return $this->dbSystemShapes;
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


class_alias(ListDbSystemShapesResponse::class, 'Google_Service_OracleDatabase_ListDbSystemShapesResponse');
