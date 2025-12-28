<?php


namespace Google\Service\Firestore;

class Target extends \Google\Model
{
  protected $documentsType = DocumentsTarget::class;
  protected $documentsDataType = '';
  
  public $expectedCount;
  
  public $once;
  protected $queryType = QueryTarget::class;
  protected $queryDataType = '';
  
  public $readTime;
  
  public $resumeToken;
  
  public $targetId;

  
  public function setDocuments(DocumentsTarget $documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
  
  public function setExpectedCount($expectedCount)
  {
    $this->expectedCount = $expectedCount;
  }
  
  public function getExpectedCount()
  {
    return $this->expectedCount;
  }
  
  public function setOnce($once)
  {
    $this->once = $once;
  }
  
  public function getOnce()
  {
    return $this->once;
  }
  
  public function setQuery(QueryTarget $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
  
  public function setResumeToken($resumeToken)
  {
    $this->resumeToken = $resumeToken;
  }
  
  public function getResumeToken()
  {
    return $this->resumeToken;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
  }
}


class_alias(Target::class, 'Google_Service_Firestore_Target');
