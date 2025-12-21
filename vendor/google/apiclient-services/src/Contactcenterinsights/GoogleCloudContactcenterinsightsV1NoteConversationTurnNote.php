<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1NoteConversationTurnNote extends \Google\Model
{
  
  public $turnIndex;

  
  public function setTurnIndex($turnIndex)
  {
    $this->turnIndex = $turnIndex;
  }
  
  public function getTurnIndex()
  {
    return $this->turnIndex;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1NoteConversationTurnNote::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1NoteConversationTurnNote');
