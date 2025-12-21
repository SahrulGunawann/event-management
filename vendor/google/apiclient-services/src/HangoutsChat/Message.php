<?php


namespace Google\Service\HangoutsChat;

class Message extends \Google\Collection
{
  protected $collection_key = 'emojiReactionSummaries';
  protected $accessoryWidgetsType = AccessoryWidget::class;
  protected $accessoryWidgetsDataType = 'array';
  protected $actionResponseType = ActionResponse::class;
  protected $actionResponseDataType = '';
  protected $annotationsType = Annotation::class;
  protected $annotationsDataType = 'array';
  
  public $argumentText;
  protected $attachedGifsType = AttachedGif::class;
  protected $attachedGifsDataType = 'array';
  protected $attachmentType = Attachment::class;
  protected $attachmentDataType = 'array';
  protected $cardsType = Card::class;
  protected $cardsDataType = 'array';
  protected $cardsV2Type = CardWithId::class;
  protected $cardsV2DataType = 'array';
  
  public $clientAssignedMessageId;
  
  public $createTime;
  
  public $deleteTime;
  protected $deletionMetadataType = DeletionMetadata::class;
  protected $deletionMetadataDataType = '';
  protected $emojiReactionSummariesType = EmojiReactionSummary::class;
  protected $emojiReactionSummariesDataType = 'array';
  
  public $fallbackText;
  
  public $formattedText;
  
  public $lastUpdateTime;
  protected $matchedUrlType = MatchedUrl::class;
  protected $matchedUrlDataType = '';
  
  public $name;
  protected $privateMessageViewerType = User::class;
  protected $privateMessageViewerDataType = '';
  protected $quotedMessageMetadataType = QuotedMessageMetadata::class;
  protected $quotedMessageMetadataDataType = '';
  protected $senderType = User::class;
  protected $senderDataType = '';
  protected $slashCommandType = SlashCommand::class;
  protected $slashCommandDataType = '';
  protected $spaceType = Space::class;
  protected $spaceDataType = '';
  
  public $text;
  protected $threadType = Thread::class;
  protected $threadDataType = '';
  
  public $threadReply;

  
  public function setAccessoryWidgets($accessoryWidgets)
  {
    $this->accessoryWidgets = $accessoryWidgets;
  }
  
  public function getAccessoryWidgets()
  {
    return $this->accessoryWidgets;
  }
  
  public function setActionResponse(ActionResponse $actionResponse)
  {
    $this->actionResponse = $actionResponse;
  }
  
  public function getActionResponse()
  {
    return $this->actionResponse;
  }
  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setArgumentText($argumentText)
  {
    $this->argumentText = $argumentText;
  }
  
  public function getArgumentText()
  {
    return $this->argumentText;
  }
  
  public function setAttachedGifs($attachedGifs)
  {
    $this->attachedGifs = $attachedGifs;
  }
  
  public function getAttachedGifs()
  {
    return $this->attachedGifs;
  }
  
  public function setAttachment($attachment)
  {
    $this->attachment = $attachment;
  }
  
  public function getAttachment()
  {
    return $this->attachment;
  }
  
  public function setCards($cards)
  {
    $this->cards = $cards;
  }
  
  public function getCards()
  {
    return $this->cards;
  }
  
  public function setCardsV2($cardsV2)
  {
    $this->cardsV2 = $cardsV2;
  }
  
  public function getCardsV2()
  {
    return $this->cardsV2;
  }
  
  public function setClientAssignedMessageId($clientAssignedMessageId)
  {
    $this->clientAssignedMessageId = $clientAssignedMessageId;
  }
  
  public function getClientAssignedMessageId()
  {
    return $this->clientAssignedMessageId;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDeletionMetadata(DeletionMetadata $deletionMetadata)
  {
    $this->deletionMetadata = $deletionMetadata;
  }
  
  public function getDeletionMetadata()
  {
    return $this->deletionMetadata;
  }
  
  public function setEmojiReactionSummaries($emojiReactionSummaries)
  {
    $this->emojiReactionSummaries = $emojiReactionSummaries;
  }
  
  public function getEmojiReactionSummaries()
  {
    return $this->emojiReactionSummaries;
  }
  
  public function setFallbackText($fallbackText)
  {
    $this->fallbackText = $fallbackText;
  }
  
  public function getFallbackText()
  {
    return $this->fallbackText;
  }
  
  public function setFormattedText($formattedText)
  {
    $this->formattedText = $formattedText;
  }
  
  public function getFormattedText()
  {
    return $this->formattedText;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
  
  public function setMatchedUrl(MatchedUrl $matchedUrl)
  {
    $this->matchedUrl = $matchedUrl;
  }
  
  public function getMatchedUrl()
  {
    return $this->matchedUrl;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrivateMessageViewer(User $privateMessageViewer)
  {
    $this->privateMessageViewer = $privateMessageViewer;
  }
  
  public function getPrivateMessageViewer()
  {
    return $this->privateMessageViewer;
  }
  
  public function setQuotedMessageMetadata(QuotedMessageMetadata $quotedMessageMetadata)
  {
    $this->quotedMessageMetadata = $quotedMessageMetadata;
  }
  
  public function getQuotedMessageMetadata()
  {
    return $this->quotedMessageMetadata;
  }
  
  public function setSender(User $sender)
  {
    $this->sender = $sender;
  }
  
  public function getSender()
  {
    return $this->sender;
  }
  
  public function setSlashCommand(SlashCommand $slashCommand)
  {
    $this->slashCommand = $slashCommand;
  }
  
  public function getSlashCommand()
  {
    return $this->slashCommand;
  }
  
  public function setSpace(Space $space)
  {
    $this->space = $space;
  }
  
  public function getSpace()
  {
    return $this->space;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setThread(Thread $thread)
  {
    $this->thread = $thread;
  }
  
  public function getThread()
  {
    return $this->thread;
  }
  
  public function setThreadReply($threadReply)
  {
    $this->threadReply = $threadReply;
  }
  
  public function getThreadReply()
  {
    return $this->threadReply;
  }
}


class_alias(Message::class, 'Google_Service_HangoutsChat_Message');
