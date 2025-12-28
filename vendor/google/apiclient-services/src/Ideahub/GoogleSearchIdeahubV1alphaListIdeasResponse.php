<?php


namespace Google\Service\Ideahub;

class GoogleSearchIdeahubV1alphaListIdeasResponse extends \Google\Collection
{
  protected $collection_key = 'ideas';
  protected $ideasType = GoogleSearchIdeahubV1alphaIdea::class;
  protected $ideasDataType = 'array';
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


class_alias(GoogleSearchIdeahubV1alphaListIdeasResponse::class, 'Google_Service_Ideahub_GoogleSearchIdeahubV1alphaListIdeasResponse');
