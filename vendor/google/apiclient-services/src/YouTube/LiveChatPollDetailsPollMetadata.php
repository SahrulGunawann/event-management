<?php


namespace Google\Service\YouTube;

class LiveChatPollDetailsPollMetadata extends \Google\Collection
{
  protected $collection_key = 'options';
  protected $optionsType = LiveChatPollDetailsPollMetadataPollOption::class;
  protected $optionsDataType = 'array';
  
  public $questionText;

  
  public function setOptions($options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
  
  public function setQuestionText($questionText)
  {
    $this->questionText = $questionText;
  }
  
  public function getQuestionText()
  {
    return $this->questionText;
  }
}


class_alias(LiveChatPollDetailsPollMetadata::class, 'Google_Service_YouTube_LiveChatPollDetailsPollMetadata');
