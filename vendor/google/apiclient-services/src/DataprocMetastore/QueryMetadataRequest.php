<?php


namespace Google\Service\DataprocMetastore;

class QueryMetadataRequest extends \Google\Model
{
  
  public $query;

  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(QueryMetadataRequest::class, 'Google_Service_DataprocMetastore_QueryMetadataRequest');
