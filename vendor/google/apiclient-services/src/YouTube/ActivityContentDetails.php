<?php


namespace Google\Service\YouTube;

class ActivityContentDetails extends \Google\Model
{
  protected $bulletinType = ActivityContentDetailsBulletin::class;
  protected $bulletinDataType = '';
  protected $channelItemType = ActivityContentDetailsChannelItem::class;
  protected $channelItemDataType = '';
  protected $commentType = ActivityContentDetailsComment::class;
  protected $commentDataType = '';
  protected $favoriteType = ActivityContentDetailsFavorite::class;
  protected $favoriteDataType = '';
  protected $likeType = ActivityContentDetailsLike::class;
  protected $likeDataType = '';
  protected $playlistItemType = ActivityContentDetailsPlaylistItem::class;
  protected $playlistItemDataType = '';
  protected $promotedItemType = ActivityContentDetailsPromotedItem::class;
  protected $promotedItemDataType = '';
  protected $recommendationType = ActivityContentDetailsRecommendation::class;
  protected $recommendationDataType = '';
  protected $socialType = ActivityContentDetailsSocial::class;
  protected $socialDataType = '';
  protected $subscriptionType = ActivityContentDetailsSubscription::class;
  protected $subscriptionDataType = '';
  protected $uploadType = ActivityContentDetailsUpload::class;
  protected $uploadDataType = '';

  
  public function setBulletin(ActivityContentDetailsBulletin $bulletin)
  {
    $this->bulletin = $bulletin;
  }
  
  public function getBulletin()
  {
    return $this->bulletin;
  }
  
  public function setChannelItem(ActivityContentDetailsChannelItem $channelItem)
  {
    $this->channelItem = $channelItem;
  }
  
  public function getChannelItem()
  {
    return $this->channelItem;
  }
  
  public function setComment(ActivityContentDetailsComment $comment)
  {
    $this->comment = $comment;
  }
  
  public function getComment()
  {
    return $this->comment;
  }
  
  public function setFavorite(ActivityContentDetailsFavorite $favorite)
  {
    $this->favorite = $favorite;
  }
  
  public function getFavorite()
  {
    return $this->favorite;
  }
  
  public function setLike(ActivityContentDetailsLike $like)
  {
    $this->like = $like;
  }
  
  public function getLike()
  {
    return $this->like;
  }
  
  public function setPlaylistItem(ActivityContentDetailsPlaylistItem $playlistItem)
  {
    $this->playlistItem = $playlistItem;
  }
  
  public function getPlaylistItem()
  {
    return $this->playlistItem;
  }
  
  public function setPromotedItem(ActivityContentDetailsPromotedItem $promotedItem)
  {
    $this->promotedItem = $promotedItem;
  }
  
  public function getPromotedItem()
  {
    return $this->promotedItem;
  }
  
  public function setRecommendation(ActivityContentDetailsRecommendation $recommendation)
  {
    $this->recommendation = $recommendation;
  }
  
  public function getRecommendation()
  {
    return $this->recommendation;
  }
  
  public function setSocial(ActivityContentDetailsSocial $social)
  {
    $this->social = $social;
  }
  
  public function getSocial()
  {
    return $this->social;
  }
  
  public function setSubscription(ActivityContentDetailsSubscription $subscription)
  {
    $this->subscription = $subscription;
  }
  
  public function getSubscription()
  {
    return $this->subscription;
  }
  
  public function setUpload(ActivityContentDetailsUpload $upload)
  {
    $this->upload = $upload;
  }
  
  public function getUpload()
  {
    return $this->upload;
  }
}


class_alias(ActivityContentDetails::class, 'Google_Service_YouTube_ActivityContentDetails');
