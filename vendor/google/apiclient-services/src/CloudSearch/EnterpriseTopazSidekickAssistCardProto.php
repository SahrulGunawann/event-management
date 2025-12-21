<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickAssistCardProto extends \Google\Model
{
  
  public const CARD_TYPE_UNKNOWN_TYPE = 'UNKNOWN_TYPE';
  
  public const CARD_TYPE_AGENDA = 'AGENDA';
  
  public const CARD_TYPE_CHANGELISTS = 'CHANGELISTS';
  
  public const CARD_TYPE_CONFLICTING_MEETINGS = 'CONFLICTING_MEETINGS';
  
  public const CARD_TYPE_CREATE_NOTES_FOR_MEETING = 'CREATE_NOTES_FOR_MEETING';
  
  public const CARD_TYPE_CREATE_NOTES_FOR_MEETING_REQUEST = 'CREATE_NOTES_FOR_MEETING_REQUEST';
  
  public const CARD_TYPE_CUSTOMER_NEWS = 'CUSTOMER_NEWS';
  
  public const CARD_TYPE_FIND_MEETING_TIME = 'FIND_MEETING_TIME';
  
  public const CARD_TYPE_NEXT_MEETING = 'NEXT_MEETING';
  
  public const CARD_TYPE_PERSONALIZED_DOCS = 'PERSONALIZED_DOCS';
  
  public const CARD_TYPE_TRENDING_DOCS = 'TRENDING_DOCS';
  
  public const CARD_TYPE_UPCOMING_TRIP = 'UPCOMING_TRIP';
  
  public const CARD_TYPE_SUMMARY = 'SUMMARY';
  
  public const CARD_TYPE_MEETINGS = 'MEETINGS';
  
  public const CARD_TYPE_HOMEPAGE = 'HOMEPAGE';
  
  public const CARD_TYPE_SHARE_MEETING_DOCS = 'SHARE_MEETING_DOCS';
  
  public const CARD_TYPE_DISCOVER_PEOPLE = 'DISCOVER_PEOPLE';
  
  public const CARD_TYPE_HOMEPAGE_V3 = 'HOMEPAGE_V3';
  
  public const CARD_TYPE_AGENDA_GROUP = 'AGENDA_GROUP';
  
  public const CARD_TYPE_WORK_IN_PROGRESS = 'WORK_IN_PROGRESS';
  
  public const CARD_TYPE_GET_AND_KEEP_AHEAD = 'GET_AND_KEEP_AHEAD';
  
  public const CARD_TYPE_GENERIC_ANSWER_CARD = 'GENERIC_ANSWER_CARD';
  
  public const CARD_TYPE_THIRD_PARTY_ANSWER_CARD = 'THIRD_PARTY_ANSWER_CARD';
  
  public const CARD_TYPE_DOMAIN_TRENDING_DOCS = 'DOMAIN_TRENDING_DOCS';
  
  public const CARD_TYPE_TEAM_TRENDING_DOCS = 'TEAM_TRENDING_DOCS';
  
  public const CARD_TYPE_DOCUMENT_LIST_ANSWER_CARD = 'DOCUMENT_LIST_ANSWER_CARD';
  
  public const CARD_TYPE_SUGGESTED_QUERY_ANSWER_CARD = 'SUGGESTED_QUERY_ANSWER_CARD';
  
  public const CARD_TYPE_PERSON_ANSWER_CARD = 'PERSON_ANSWER_CARD';
  
  public const CARD_TYPE_RELATED_PEOPLE_ANSWER_CARD = 'RELATED_PEOPLE_ANSWER_CARD';
  
  public const CARD_TYPE_PERSON_KNOWLEDGE_CARD = 'PERSON_KNOWLEDGE_CARD';
  
  public const CARD_TYPE_PEOPLE_SEARCH_PROMOTION_CARD = 'PEOPLE_SEARCH_PROMOTION_CARD';
  protected $agendaGroupCardProtoType = EnterpriseTopazSidekickAgendaGroupCardProto::class;
  protected $agendaGroupCardProtoDataType = '';
  protected $cardMetadataType = EnterpriseTopazSidekickCardMetadata::class;
  protected $cardMetadataDataType = '';
  
  public $cardType;
  protected $conflictingMeetingsCardType = EnterpriseTopazSidekickConflictingEventsCardProto::class;
  protected $conflictingMeetingsCardDataType = '';
  protected $documentListCardType = EnterpriseTopazSidekickDocumentPerCategoryList::class;
  protected $documentListCardDataType = '';
  protected $documentsWithMentionsType = EnterpriseTopazSidekickDocumentPerCategoryList::class;
  protected $documentsWithMentionsDataType = '';
  protected $findMeetingTimeCardType = EnterpriseTopazSidekickFindMeetingTimeCardProto::class;
  protected $findMeetingTimeCardDataType = '';
  protected $genericAnswerCardType = EnterpriseTopazSidekickGenericAnswerCard::class;
  protected $genericAnswerCardDataType = '';
  protected $getAndKeepAheadCardType = EnterpriseTopazSidekickGetAndKeepAheadCardProto::class;
  protected $getAndKeepAheadCardDataType = '';
  protected $meetingType = EnterpriseTopazSidekickAgendaEntry::class;
  protected $meetingDataType = '';
  protected $meetingNotesCardType = EnterpriseTopazSidekickMeetingNotesCardProto::class;
  protected $meetingNotesCardDataType = '';
  protected $meetingNotesCardRequestType = EnterpriseTopazSidekickMeetingNotesCardRequest::class;
  protected $meetingNotesCardRequestDataType = '';
  protected $peopleDisambiguationCardType = EnterpriseTopazSidekickPeopleDisambiguationCard::class;
  protected $peopleDisambiguationCardDataType = '';
  protected $peoplePromotionCardType = PeoplePromotionCard::class;
  protected $peoplePromotionCardDataType = '';
  protected $personAnswerCardType = EnterpriseTopazSidekickPeopleAnswerPersonAnswerCard::class;
  protected $personAnswerCardDataType = '';
  protected $personProfileCardType = EnterpriseTopazSidekickPersonProfileCard::class;
  protected $personProfileCardDataType = '';
  protected $personalizedDocsCardType = EnterpriseTopazSidekickPersonalizedDocsCardProto::class;
  protected $personalizedDocsCardDataType = '';
  protected $relatedPeopleAnswerCardType = EnterpriseTopazSidekickPeopleAnswerRelatedPeopleAnswerCard::class;
  protected $relatedPeopleAnswerCardDataType = '';
  protected $shareMeetingDocsCardType = EnterpriseTopazSidekickShareMeetingDocsCardProto::class;
  protected $shareMeetingDocsCardDataType = '';
  protected $sharedDocumentsType = EnterpriseTopazSidekickDocumentPerCategoryList::class;
  protected $sharedDocumentsDataType = '';
  protected $suggestedQueryAnswerCardType = EnterpriseTopazSidekickAnswerSuggestedQueryAnswerCard::class;
  protected $suggestedQueryAnswerCardDataType = '';
  protected $thirdPartyAnswerCardType = ThirdPartyGenericCard::class;
  protected $thirdPartyAnswerCardDataType = '';
  protected $workInProgressCardProtoType = EnterpriseTopazSidekickRecentDocumentsCardProto::class;
  protected $workInProgressCardProtoDataType = '';

  
  public function setAgendaGroupCardProto(EnterpriseTopazSidekickAgendaGroupCardProto $agendaGroupCardProto)
  {
    $this->agendaGroupCardProto = $agendaGroupCardProto;
  }
  
  public function getAgendaGroupCardProto()
  {
    return $this->agendaGroupCardProto;
  }
  
  public function setCardMetadata(EnterpriseTopazSidekickCardMetadata $cardMetadata)
  {
    $this->cardMetadata = $cardMetadata;
  }
  
  public function getCardMetadata()
  {
    return $this->cardMetadata;
  }
  
  public function setCardType($cardType)
  {
    $this->cardType = $cardType;
  }
  
  public function getCardType()
  {
    return $this->cardType;
  }
  
  public function setConflictingMeetingsCard(EnterpriseTopazSidekickConflictingEventsCardProto $conflictingMeetingsCard)
  {
    $this->conflictingMeetingsCard = $conflictingMeetingsCard;
  }
  
  public function getConflictingMeetingsCard()
  {
    return $this->conflictingMeetingsCard;
  }
  
  public function setDocumentListCard(EnterpriseTopazSidekickDocumentPerCategoryList $documentListCard)
  {
    $this->documentListCard = $documentListCard;
  }
  
  public function getDocumentListCard()
  {
    return $this->documentListCard;
  }
  
  public function setDocumentsWithMentions(EnterpriseTopazSidekickDocumentPerCategoryList $documentsWithMentions)
  {
    $this->documentsWithMentions = $documentsWithMentions;
  }
  
  public function getDocumentsWithMentions()
  {
    return $this->documentsWithMentions;
  }
  
  public function setFindMeetingTimeCard(EnterpriseTopazSidekickFindMeetingTimeCardProto $findMeetingTimeCard)
  {
    $this->findMeetingTimeCard = $findMeetingTimeCard;
  }
  
  public function getFindMeetingTimeCard()
  {
    return $this->findMeetingTimeCard;
  }
  
  public function setGenericAnswerCard(EnterpriseTopazSidekickGenericAnswerCard $genericAnswerCard)
  {
    $this->genericAnswerCard = $genericAnswerCard;
  }
  
  public function getGenericAnswerCard()
  {
    return $this->genericAnswerCard;
  }
  
  public function setGetAndKeepAheadCard(EnterpriseTopazSidekickGetAndKeepAheadCardProto $getAndKeepAheadCard)
  {
    $this->getAndKeepAheadCard = $getAndKeepAheadCard;
  }
  
  public function getGetAndKeepAheadCard()
  {
    return $this->getAndKeepAheadCard;
  }
  
  public function setMeeting(EnterpriseTopazSidekickAgendaEntry $meeting)
  {
    $this->meeting = $meeting;
  }
  
  public function getMeeting()
  {
    return $this->meeting;
  }
  
  public function setMeetingNotesCard(EnterpriseTopazSidekickMeetingNotesCardProto $meetingNotesCard)
  {
    $this->meetingNotesCard = $meetingNotesCard;
  }
  
  public function getMeetingNotesCard()
  {
    return $this->meetingNotesCard;
  }
  
  public function setMeetingNotesCardRequest(EnterpriseTopazSidekickMeetingNotesCardRequest $meetingNotesCardRequest)
  {
    $this->meetingNotesCardRequest = $meetingNotesCardRequest;
  }
  
  public function getMeetingNotesCardRequest()
  {
    return $this->meetingNotesCardRequest;
  }
  
  public function setPeopleDisambiguationCard(EnterpriseTopazSidekickPeopleDisambiguationCard $peopleDisambiguationCard)
  {
    $this->peopleDisambiguationCard = $peopleDisambiguationCard;
  }
  
  public function getPeopleDisambiguationCard()
  {
    return $this->peopleDisambiguationCard;
  }
  
  public function setPeoplePromotionCard(PeoplePromotionCard $peoplePromotionCard)
  {
    $this->peoplePromotionCard = $peoplePromotionCard;
  }
  
  public function getPeoplePromotionCard()
  {
    return $this->peoplePromotionCard;
  }
  
  public function setPersonAnswerCard(EnterpriseTopazSidekickPeopleAnswerPersonAnswerCard $personAnswerCard)
  {
    $this->personAnswerCard = $personAnswerCard;
  }
  
  public function getPersonAnswerCard()
  {
    return $this->personAnswerCard;
  }
  
  public function setPersonProfileCard(EnterpriseTopazSidekickPersonProfileCard $personProfileCard)
  {
    $this->personProfileCard = $personProfileCard;
  }
  
  public function getPersonProfileCard()
  {
    return $this->personProfileCard;
  }
  
  public function setPersonalizedDocsCard(EnterpriseTopazSidekickPersonalizedDocsCardProto $personalizedDocsCard)
  {
    $this->personalizedDocsCard = $personalizedDocsCard;
  }
  
  public function getPersonalizedDocsCard()
  {
    return $this->personalizedDocsCard;
  }
  
  public function setRelatedPeopleAnswerCard(EnterpriseTopazSidekickPeopleAnswerRelatedPeopleAnswerCard $relatedPeopleAnswerCard)
  {
    $this->relatedPeopleAnswerCard = $relatedPeopleAnswerCard;
  }
  
  public function getRelatedPeopleAnswerCard()
  {
    return $this->relatedPeopleAnswerCard;
  }
  
  public function setShareMeetingDocsCard(EnterpriseTopazSidekickShareMeetingDocsCardProto $shareMeetingDocsCard)
  {
    $this->shareMeetingDocsCard = $shareMeetingDocsCard;
  }
  
  public function getShareMeetingDocsCard()
  {
    return $this->shareMeetingDocsCard;
  }
  
  public function setSharedDocuments(EnterpriseTopazSidekickDocumentPerCategoryList $sharedDocuments)
  {
    $this->sharedDocuments = $sharedDocuments;
  }
  
  public function getSharedDocuments()
  {
    return $this->sharedDocuments;
  }
  
  public function setSuggestedQueryAnswerCard(EnterpriseTopazSidekickAnswerSuggestedQueryAnswerCard $suggestedQueryAnswerCard)
  {
    $this->suggestedQueryAnswerCard = $suggestedQueryAnswerCard;
  }
  
  public function getSuggestedQueryAnswerCard()
  {
    return $this->suggestedQueryAnswerCard;
  }
  
  public function setThirdPartyAnswerCard(ThirdPartyGenericCard $thirdPartyAnswerCard)
  {
    $this->thirdPartyAnswerCard = $thirdPartyAnswerCard;
  }
  
  public function getThirdPartyAnswerCard()
  {
    return $this->thirdPartyAnswerCard;
  }
  
  public function setWorkInProgressCardProto(EnterpriseTopazSidekickRecentDocumentsCardProto $workInProgressCardProto)
  {
    $this->workInProgressCardProto = $workInProgressCardProto;
  }
  
  public function getWorkInProgressCardProto()
  {
    return $this->workInProgressCardProto;
  }
}


class_alias(EnterpriseTopazSidekickAssistCardProto::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickAssistCardProto');
