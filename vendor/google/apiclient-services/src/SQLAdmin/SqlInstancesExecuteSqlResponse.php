<?php


namespace Google\Service\SQLAdmin;

class SqlInstancesExecuteSqlResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  protected $messagesType = Message::class;
  protected $messagesDataType = 'array';
  protected $metadataType = Metadata::class;
  protected $metadataDataType = '';
  protected $resultsType = QueryResult::class;
  protected $resultsDataType = 'array';
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
  
  public function setMetadata(Metadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(SqlInstancesExecuteSqlResponse::class, 'Google_Service_SQLAdmin_SqlInstancesExecuteSqlResponse');
