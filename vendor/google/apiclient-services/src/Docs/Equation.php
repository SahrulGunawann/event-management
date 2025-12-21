<?php


namespace Google\Service\Docs;

class Equation extends \Google\Collection
{
  protected $collection_key = 'suggestedInsertionIds';
  
  public $suggestedDeletionIds;
  
  public $suggestedInsertionIds;

  
  public function setSuggestedDeletionIds($suggestedDeletionIds)
  {
    $this->suggestedDeletionIds = $suggestedDeletionIds;
  }
  
  public function getSuggestedDeletionIds()
  {
    return $this->suggestedDeletionIds;
  }
  
  public function setSuggestedInsertionIds($suggestedInsertionIds)
  {
    $this->suggestedInsertionIds = $suggestedInsertionIds;
  }
  
  public function getSuggestedInsertionIds()
  {
    return $this->suggestedInsertionIds;
  }
}


class_alias(Equation::class, 'Google_Service_Docs_Equation');
