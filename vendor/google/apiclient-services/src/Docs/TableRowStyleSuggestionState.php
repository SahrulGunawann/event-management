<?php


namespace Google\Service\Docs;

class TableRowStyleSuggestionState extends \Google\Model
{
  
  public $minRowHeightSuggested;

  
  public function setMinRowHeightSuggested($minRowHeightSuggested)
  {
    $this->minRowHeightSuggested = $minRowHeightSuggested;
  }
  
  public function getMinRowHeightSuggested()
  {
    return $this->minRowHeightSuggested;
  }
}


class_alias(TableRowStyleSuggestionState::class, 'Google_Service_Docs_TableRowStyleSuggestionState');
