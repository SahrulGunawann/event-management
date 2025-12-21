<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedChatItemActivityInfo extends \Google\Model
{
  protected $feedItemNudgeType = AppsDynamiteSharedChatItemActivityInfoFeedItemNudge::class;
  protected $feedItemNudgeDataType = '';
  protected $feedItemReactionsType = AppsDynamiteSharedChatItemActivityInfoFeedItemReactions::class;
  protected $feedItemReactionsDataType = '';
  protected $feedItemThreadReplyType = AppsDynamiteSharedChatItemActivityInfoFeedItemThreadReply::class;
  protected $feedItemThreadReplyDataType = '';
  protected $feedItemUserMentionType = AppsDynamiteSharedChatItemActivityInfoFeedItemUserMention::class;
  protected $feedItemUserMentionDataType = '';

  
  public function setFeedItemNudge(AppsDynamiteSharedChatItemActivityInfoFeedItemNudge $feedItemNudge)
  {
    $this->feedItemNudge = $feedItemNudge;
  }
  
  public function getFeedItemNudge()
  {
    return $this->feedItemNudge;
  }
  
  public function setFeedItemReactions(AppsDynamiteSharedChatItemActivityInfoFeedItemReactions $feedItemReactions)
  {
    $this->feedItemReactions = $feedItemReactions;
  }
  
  public function getFeedItemReactions()
  {
    return $this->feedItemReactions;
  }
  
  public function setFeedItemThreadReply(AppsDynamiteSharedChatItemActivityInfoFeedItemThreadReply $feedItemThreadReply)
  {
    $this->feedItemThreadReply = $feedItemThreadReply;
  }
  
  public function getFeedItemThreadReply()
  {
    return $this->feedItemThreadReply;
  }
  
  public function setFeedItemUserMention(AppsDynamiteSharedChatItemActivityInfoFeedItemUserMention $feedItemUserMention)
  {
    $this->feedItemUserMention = $feedItemUserMention;
  }
  
  public function getFeedItemUserMention()
  {
    return $this->feedItemUserMention;
  }
}


class_alias(AppsDynamiteSharedChatItemActivityInfo::class, 'Google_Service_CloudSearch_AppsDynamiteSharedChatItemActivityInfo');
