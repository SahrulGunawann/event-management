<?php


namespace Google\Service\Classroom;

class ListRubricsResponse extends \Google\Collection
{
  protected $collection_key = 'rubrics';
  
  public $nextPageToken;
  protected $rubricsType = Rubric::class;
  protected $rubricsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRubrics($rubrics)
  {
    $this->rubrics = $rubrics;
  }
  
  public function getRubrics()
  {
    return $this->rubrics;
  }
}


class_alias(ListRubricsResponse::class, 'Google_Service_Classroom_ListRubricsResponse');
