<?php


namespace Google\Service\SearchConsole;

class Item extends \Google\Collection
{
  protected $collection_key = 'issues';
  protected $issuesType = RichResultsIssue::class;
  protected $issuesDataType = 'array';
  
  public $name;

  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Item::class, 'Google_Service_SearchConsole_Item');
