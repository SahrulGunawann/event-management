<?php


namespace Google\Service\YouTube;

class VideoSuggestionsTagSuggestion extends \Google\Collection
{
  protected $collection_key = 'categoryRestricts';
  
  public $categoryRestricts;
  
  public $tag;

  
  public function setCategoryRestricts($categoryRestricts)
  {
    $this->categoryRestricts = $categoryRestricts;
  }
  
  public function getCategoryRestricts()
  {
    return $this->categoryRestricts;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(VideoSuggestionsTagSuggestion::class, 'Google_Service_YouTube_VideoSuggestionsTagSuggestion');
