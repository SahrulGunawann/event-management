<?php


namespace Google\Service\YouTube;

class LiveChatPollDetailsPollMetadataPollOption extends \Google\Model
{
  
  public $optionText;
  
  public $tally;

  
  public function setOptionText($optionText)
  {
    $this->optionText = $optionText;
  }
  
  public function getOptionText()
  {
    return $this->optionText;
  }
  
  public function setTally($tally)
  {
    $this->tally = $tally;
  }
  
  public function getTally()
  {
    return $this->tally;
  }
}


class_alias(LiveChatPollDetailsPollMetadataPollOption::class, 'Google_Service_YouTube_LiveChatPollDetailsPollMetadataPollOption');
