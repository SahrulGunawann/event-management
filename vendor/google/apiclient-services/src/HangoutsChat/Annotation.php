<?php


namespace Google\Service\HangoutsChat;

class Annotation extends \Google\Model
{
  
  public const TYPE_ANNOTATION_TYPE_UNSPECIFIED = 'ANNOTATION_TYPE_UNSPECIFIED';
  
  public const TYPE_USER_MENTION = 'USER_MENTION';
  
  public const TYPE_SLASH_COMMAND = 'SLASH_COMMAND';
  
  public const TYPE_RICH_LINK = 'RICH_LINK';
  
  public const TYPE_CUSTOM_EMOJI = 'CUSTOM_EMOJI';
  protected $customEmojiMetadataType = CustomEmojiMetadata::class;
  protected $customEmojiMetadataDataType = '';
  
  public $length;
  protected $richLinkMetadataType = RichLinkMetadata::class;
  protected $richLinkMetadataDataType = '';
  protected $slashCommandType = SlashCommandMetadata::class;
  protected $slashCommandDataType = '';
  
  public $startIndex;
  
  public $type;
  protected $userMentionType = UserMentionMetadata::class;
  protected $userMentionDataType = '';

  
  public function setCustomEmojiMetadata(CustomEmojiMetadata $customEmojiMetadata)
  {
    $this->customEmojiMetadata = $customEmojiMetadata;
  }
  
  public function getCustomEmojiMetadata()
  {
    return $this->customEmojiMetadata;
  }
  
  public function setLength($length)
  {
    $this->length = $length;
  }
  
  public function getLength()
  {
    return $this->length;
  }
  
  public function setRichLinkMetadata(RichLinkMetadata $richLinkMetadata)
  {
    $this->richLinkMetadata = $richLinkMetadata;
  }
  
  public function getRichLinkMetadata()
  {
    return $this->richLinkMetadata;
  }
  
  public function setSlashCommand(SlashCommandMetadata $slashCommand)
  {
    $this->slashCommand = $slashCommand;
  }
  
  public function getSlashCommand()
  {
    return $this->slashCommand;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUserMention(UserMentionMetadata $userMention)
  {
    $this->userMention = $userMention;
  }
  
  public function getUserMention()
  {
    return $this->userMention;
  }
}


class_alias(Annotation::class, 'Google_Service_HangoutsChat_Annotation');
