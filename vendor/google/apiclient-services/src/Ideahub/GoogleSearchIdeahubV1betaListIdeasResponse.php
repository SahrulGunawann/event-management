<?php


namespace Google\Service\Ideahub;

class GoogleSearchIdeahubV1betaListIdeasResponse extends \Google\Collection
{
  protected $collection_key = 'ideas';
  protected $ideasType = GoogleSearchIdeahubV1betaIdea::class;
  protected $ideasDataType = 'array';
  public $ideas;
  
  public $nextPageToken;

  
  public function setIdeas($ideas)
  {
    $this->ideas = $ideas;
  }
  
  public function getIdeas()
  {
    return $this->ideas;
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


class_alias(GoogleSearchIdeahubV1betaListIdeasResponse::class, 'Google_Service_Ideahub_GoogleSearchIdeahubV1betaListIdeasResponse');
