<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DataStoreConnectionSignalsSafetySignals extends \Google\Model
{
  
  public const BANNED_PHRASE_MATCH_BANNED_PHRASE_MATCH_UNSPECIFIED = 'BANNED_PHRASE_MATCH_UNSPECIFIED';
  
  public const BANNED_PHRASE_MATCH_BANNED_PHRASE_MATCH_NONE = 'BANNED_PHRASE_MATCH_NONE';
  
  public const BANNED_PHRASE_MATCH_BANNED_PHRASE_MATCH_QUERY = 'BANNED_PHRASE_MATCH_QUERY';
  
  public const BANNED_PHRASE_MATCH_BANNED_PHRASE_MATCH_RESPONSE = 'BANNED_PHRASE_MATCH_RESPONSE';
  
  public const DECISION_SAFETY_DECISION_UNSPECIFIED = 'SAFETY_DECISION_UNSPECIFIED';
  
  public const DECISION_ACCEPTED_BY_SAFETY_CHECK = 'ACCEPTED_BY_SAFETY_CHECK';
  
  public const DECISION_REJECTED_BY_SAFETY_CHECK = 'REJECTED_BY_SAFETY_CHECK';
  
  public $bannedPhraseMatch;
  
  public $decision;
  
  public $matchedBannedPhrase;

  
  public function setBannedPhraseMatch($bannedPhraseMatch)
  {
    $this->bannedPhraseMatch = $bannedPhraseMatch;
  }
  
  public function getBannedPhraseMatch()
  {
    return $this->bannedPhraseMatch;
  }
  
  public function setDecision($decision)
  {
    $this->decision = $decision;
  }
  
  public function getDecision()
  {
    return $this->decision;
  }
  
  public function setMatchedBannedPhrase($matchedBannedPhrase)
  {
    $this->matchedBannedPhrase = $matchedBannedPhrase;
  }
  
  public function getMatchedBannedPhrase()
  {
    return $this->matchedBannedPhrase;
  }
}


class_alias(GoogleCloudDialogflowCxV3DataStoreConnectionSignalsSafetySignals::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DataStoreConnectionSignalsSafetySignals');
