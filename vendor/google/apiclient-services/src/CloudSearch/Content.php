<?php


namespace Google\Service\CloudSearch;

class Content extends \Google\Collection
{
  protected $collection_key = 'actions';
  protected $actionsType = Action::class;
  protected $actionsDataType = 'array';
  protected $descriptionType = SafeHtmlProto::class;
  protected $descriptionDataType = '';
  protected $subtitleType = BackgroundColoredText::class;
  protected $subtitleDataType = '';
  protected $titleType = BackgroundColoredText::class;
  protected $titleDataType = '';

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setDescription(SafeHtmlProto $description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setSubtitle(BackgroundColoredText $subtitle)
  {
    $this->subtitle = $subtitle;
  }
  
  public function getSubtitle()
  {
    return $this->subtitle;
  }
  
  public function setTitle(BackgroundColoredText $title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(Content::class, 'Google_Service_CloudSearch_Content');
