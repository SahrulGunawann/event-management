<?php


namespace Google\Service\Classroom;

class ListCourseAliasesResponse extends \Google\Collection
{
  protected $collection_key = 'aliases';
  protected $aliasesType = CourseAlias::class;
  protected $aliasesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAliases($aliases)
  {
    $this->aliases = $aliases;
  }
  
  public function getAliases()
  {
    return $this->aliases;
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


class_alias(ListCourseAliasesResponse::class, 'Google_Service_Classroom_ListCourseAliasesResponse');
