<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteV1ApiCompatV1Attachment extends \Google\Collection
{
  protected $collection_key = 'mrkdwn_in';
  protected $internal_gapi_mappings = [
        "attachmentType" => "attachment_type",
        "authorIcon" => "author_icon",
        "authorLink" => "author_link",
        "authorName" => "author_name",
        "callbackId" => "callback_id",
        "footerIcon" => "footer_icon",
        "imageUrl" => "image_url",
        "mrkdwnIn" => "mrkdwn_in",
        "thumbUrl" => "thumb_url",
        "titleLink" => "title_link",
  ];
  protected $actionsType = AppsDynamiteV1ApiCompatV1Action::class;
  protected $actionsDataType = 'array';
  
  public $attachmentType;
  
  public $authorIcon;
  
  public $authorLink;
  
  public $authorName;
  
  public $callbackId;
  
  public $color;
  
  public $fallback;
  protected $fieldsType = AppsDynamiteV1ApiCompatV1Field::class;
  protected $fieldsDataType = 'array';
  
  public $footer;
  
  public $footerIcon;
  
  public $imageUrl;
  
  public $mrkdwnIn;
  
  public $pretext;
  
  public $text;
  
  public $thumbUrl;
  
  public $title;
  
  public $titleLink;
  
  public $ts;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setAttachmentType($attachmentType)
  {
    $this->attachmentType = $attachmentType;
  }
  
  public function getAttachmentType()
  {
    return $this->attachmentType;
  }
  
  public function setAuthorIcon($authorIcon)
  {
    $this->authorIcon = $authorIcon;
  }
  
  public function getAuthorIcon()
  {
    return $this->authorIcon;
  }
  
  public function setAuthorLink($authorLink)
  {
    $this->authorLink = $authorLink;
  }
  
  public function getAuthorLink()
  {
    return $this->authorLink;
  }
  
  public function setAuthorName($authorName)
  {
    $this->authorName = $authorName;
  }
  
  public function getAuthorName()
  {
    return $this->authorName;
  }
  
  public function setCallbackId($callbackId)
  {
    $this->callbackId = $callbackId;
  }
  
  public function getCallbackId()
  {
    return $this->callbackId;
  }
  
  public function setColor($color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setFallback($fallback)
  {
    $this->fallback = $fallback;
  }
  
  public function getFallback()
  {
    return $this->fallback;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setFooter($footer)
  {
    $this->footer = $footer;
  }
  
  public function getFooter()
  {
    return $this->footer;
  }
  
  public function setFooterIcon($footerIcon)
  {
    $this->footerIcon = $footerIcon;
  }
  
  public function getFooterIcon()
  {
    return $this->footerIcon;
  }
  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  
  public function setMrkdwnIn($mrkdwnIn)
  {
    $this->mrkdwnIn = $mrkdwnIn;
  }
  
  public function getMrkdwnIn()
  {
    return $this->mrkdwnIn;
  }
  
  public function setPretext($pretext)
  {
    $this->pretext = $pretext;
  }
  
  public function getPretext()
  {
    return $this->pretext;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setThumbUrl($thumbUrl)
  {
    $this->thumbUrl = $thumbUrl;
  }
  
  public function getThumbUrl()
  {
    return $this->thumbUrl;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTitleLink($titleLink)
  {
    $this->titleLink = $titleLink;
  }
  
  public function getTitleLink()
  {
    return $this->titleLink;
  }
  
  public function setTs($ts)
  {
    $this->ts = $ts;
  }
  
  public function getTs()
  {
    return $this->ts;
  }
}


class_alias(AppsDynamiteV1ApiCompatV1Attachment::class, 'Google_Service_CloudSearch_AppsDynamiteV1ApiCompatV1Attachment');
