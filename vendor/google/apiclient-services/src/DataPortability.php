<?php


namespace Google\Service;

use Google\Client;


class DataPortability extends \Google\Service
{
  
  const DATAPORTABILITY_ALERTS_SUBSCRIPTIONS =
      "https://www.googleapis.com/auth/dataportability.alerts.subscriptions";
  
  const DATAPORTABILITY_CHROME_AUTOFILL =
      "https://www.googleapis.com/auth/dataportability.chrome.autofill";
  
  const DATAPORTABILITY_CHROME_BOOKMARKS =
      "https://www.googleapis.com/auth/dataportability.chrome.bookmarks";
  
  const DATAPORTABILITY_CHROME_DICTIONARY =
      "https://www.googleapis.com/auth/dataportability.chrome.dictionary";
  
  const DATAPORTABILITY_CHROME_EXTENSIONS =
      "https://www.googleapis.com/auth/dataportability.chrome.extensions";
  
  const DATAPORTABILITY_CHROME_HISTORY =
      "https://www.googleapis.com/auth/dataportability.chrome.history";
  
  const DATAPORTABILITY_CHROME_READING_LIST =
      "https://www.googleapis.com/auth/dataportability.chrome.reading_list";
  
  const DATAPORTABILITY_CHROME_SETTINGS =
      "https://www.googleapis.com/auth/dataportability.chrome.settings";
  
  const DATAPORTABILITY_DISCOVER_FOLLOWS =
      "https://www.googleapis.com/auth/dataportability.discover.follows";
  
  const DATAPORTABILITY_DISCOVER_LIKES =
      "https://www.googleapis.com/auth/dataportability.discover.likes";
  
  const DATAPORTABILITY_DISCOVER_NOT_INTERESTED =
      "https://www.googleapis.com/auth/dataportability.discover.not_interested";
  
  const DATAPORTABILITY_MAPS_ALIASED_PLACES =
      "https://www.googleapis.com/auth/dataportability.maps.aliased_places";
  
  const DATAPORTABILITY_MAPS_COMMUTE_ROUTES =
      "https://www.googleapis.com/auth/dataportability.maps.commute_routes";
  
  const DATAPORTABILITY_MAPS_COMMUTE_SETTINGS =
      "https://www.googleapis.com/auth/dataportability.maps.commute_settings";
  
  const DATAPORTABILITY_MAPS_EV_PROFILE =
      "https://www.googleapis.com/auth/dataportability.maps.ev_profile";
  
  const DATAPORTABILITY_MAPS_FACTUAL_CONTRIBUTIONS =
      "https://www.googleapis.com/auth/dataportability.maps.factual_contributions";
  
  const DATAPORTABILITY_MAPS_OFFERING_CONTRIBUTIONS =
      "https://www.googleapis.com/auth/dataportability.maps.offering_contributions";
  
  const DATAPORTABILITY_MAPS_PHOTOS_VIDEOS =
      "https://www.googleapis.com/auth/dataportability.maps.photos_videos";
  
  const DATAPORTABILITY_MAPS_QUESTIONS_ANSWERS =
      "https://www.googleapis.com/auth/dataportability.maps.questions_answers";
  
  const DATAPORTABILITY_MAPS_REVIEWS =
      "https://www.googleapis.com/auth/dataportability.maps.reviews";
  
  const DATAPORTABILITY_MAPS_STARRED_PLACES =
      "https://www.googleapis.com/auth/dataportability.maps.starred_places";
  
  const DATAPORTABILITY_MAPS_VEHICLE_PROFILE =
      "https://www.googleapis.com/auth/dataportability.maps.vehicle_profile";
  
  const DATAPORTABILITY_MYACTIVITY_MAPS =
      "https://www.googleapis.com/auth/dataportability.myactivity.maps";
  
  const DATAPORTABILITY_MYACTIVITY_MYADCENTER =
      "https://www.googleapis.com/auth/dataportability.myactivity.myadcenter";
  
  const DATAPORTABILITY_MYACTIVITY_PLAY =
      "https://www.googleapis.com/auth/dataportability.myactivity.play";
  
  const DATAPORTABILITY_MYACTIVITY_SEARCH =
      "https://www.googleapis.com/auth/dataportability.myactivity.search";
  
  const DATAPORTABILITY_MYACTIVITY_SHOPPING =
      "https://www.googleapis.com/auth/dataportability.myactivity.shopping";
  
  const DATAPORTABILITY_MYACTIVITY_YOUTUBE =
      "https://www.googleapis.com/auth/dataportability.myactivity.youtube";
  
  const DATAPORTABILITY_MYMAPS_MAPS =
      "https://www.googleapis.com/auth/dataportability.mymaps.maps";
  
  const DATAPORTABILITY_ORDER_RESERVE_PURCHASES_RESERVATIONS =
      "https://www.googleapis.com/auth/dataportability.order_reserve.purchases_reservations";
  
  const DATAPORTABILITY_PLAY_DEVICES =
      "https://www.googleapis.com/auth/dataportability.play.devices";
  
  const DATAPORTABILITY_PLAY_GROUPING =
      "https://www.googleapis.com/auth/dataportability.play.grouping";
  
  const DATAPORTABILITY_PLAY_INSTALLS =
      "https://www.googleapis.com/auth/dataportability.play.installs";
  
  const DATAPORTABILITY_PLAY_LIBRARY =
      "https://www.googleapis.com/auth/dataportability.play.library";
  
  const DATAPORTABILITY_PLAY_PLAYPOINTS =
      "https://www.googleapis.com/auth/dataportability.play.playpoints";
  
  const DATAPORTABILITY_PLAY_PROMOTIONS =
      "https://www.googleapis.com/auth/dataportability.play.promotions";
  
  const DATAPORTABILITY_PLAY_PURCHASES =
      "https://www.googleapis.com/auth/dataportability.play.purchases";
  
  const DATAPORTABILITY_PLAY_REDEMPTIONS =
      "https://www.googleapis.com/auth/dataportability.play.redemptions";
  
  const DATAPORTABILITY_PLAY_SUBSCRIPTIONS =
      "https://www.googleapis.com/auth/dataportability.play.subscriptions";
  
  const DATAPORTABILITY_PLAY_USERSETTINGS =
      "https://www.googleapis.com/auth/dataportability.play.usersettings";
  
  const DATAPORTABILITY_SAVED_COLLECTIONS =
      "https://www.googleapis.com/auth/dataportability.saved.collections";
  
  const DATAPORTABILITY_SEARCH_UGC_COMMENTS =
      "https://www.googleapis.com/auth/dataportability.search_ugc.comments";
  
  const DATAPORTABILITY_SEARCH_UGC_MEDIA_REVIEWS_AND_STARS =
      "https://www.googleapis.com/auth/dataportability.search_ugc.media.reviews_and_stars";
  
  const DATAPORTABILITY_SEARCH_UGC_MEDIA_STREAMING_VIDEO_PROVIDERS =
      "https://www.googleapis.com/auth/dataportability.search_ugc.media.streaming_video_providers";
  
  const DATAPORTABILITY_SEARCH_UGC_MEDIA_THUMBS =
      "https://www.googleapis.com/auth/dataportability.search_ugc.media.thumbs";
  
  const DATAPORTABILITY_SEARCH_UGC_MEDIA_WATCHED =
      "https://www.googleapis.com/auth/dataportability.search_ugc.media.watched";
  
  const DATAPORTABILITY_SEARCHNOTIFICATIONS_SETTINGS =
      "https://www.googleapis.com/auth/dataportability.searchnotifications.settings";
  
  const DATAPORTABILITY_SEARCHNOTIFICATIONS_SUBSCRIPTIONS =
      "https://www.googleapis.com/auth/dataportability.searchnotifications.subscriptions";
  
  const DATAPORTABILITY_SHOPPING_ADDRESSES =
      "https://www.googleapis.com/auth/dataportability.shopping.addresses";
  
  const DATAPORTABILITY_SHOPPING_REVIEWS =
      "https://www.googleapis.com/auth/dataportability.shopping.reviews";
  
  const DATAPORTABILITY_STREETVIEW_IMAGERY =
      "https://www.googleapis.com/auth/dataportability.streetview.imagery";
  
  const DATAPORTABILITY_YOUTUBE_CHANNEL =
      "https://www.googleapis.com/auth/dataportability.youtube.channel";
  
  const DATAPORTABILITY_YOUTUBE_CLIPS =
      "https://www.googleapis.com/auth/dataportability.youtube.clips";
  
  const DATAPORTABILITY_YOUTUBE_COMMENTS =
      "https://www.googleapis.com/auth/dataportability.youtube.comments";
  
  const DATAPORTABILITY_YOUTUBE_CONVERSATIONS =
      "https://www.googleapis.com/auth/dataportability.youtube.conversations";
  
  const DATAPORTABILITY_YOUTUBE_LIVE_CHAT =
      "https://www.googleapis.com/auth/dataportability.youtube.live_chat";
  
  const DATAPORTABILITY_YOUTUBE_MUSIC =
      "https://www.googleapis.com/auth/dataportability.youtube.music";
  
  const DATAPORTABILITY_YOUTUBE_PLAYABLE =
      "https://www.googleapis.com/auth/dataportability.youtube.playable";
  
  const DATAPORTABILITY_YOUTUBE_POSTS =
      "https://www.googleapis.com/auth/dataportability.youtube.posts";
  
  const DATAPORTABILITY_YOUTUBE_PRIVATE_PLAYLISTS =
      "https://www.googleapis.com/auth/dataportability.youtube.private_playlists";
  
  const DATAPORTABILITY_YOUTUBE_PRIVATE_VIDEOS =
      "https://www.googleapis.com/auth/dataportability.youtube.private_videos";
  
  const DATAPORTABILITY_YOUTUBE_PUBLIC_PLAYLISTS =
      "https://www.googleapis.com/auth/dataportability.youtube.public_playlists";
  
  const DATAPORTABILITY_YOUTUBE_PUBLIC_VIDEOS =
      "https://www.googleapis.com/auth/dataportability.youtube.public_videos";
  
  const DATAPORTABILITY_YOUTUBE_SHOPPING =
      "https://www.googleapis.com/auth/dataportability.youtube.shopping";
  
  const DATAPORTABILITY_YOUTUBE_SUBSCRIPTIONS =
      "https://www.googleapis.com/auth/dataportability.youtube.subscriptions";
  
  const DATAPORTABILITY_YOUTUBE_UNLISTED_PLAYLISTS =
      "https://www.googleapis.com/auth/dataportability.youtube.unlisted_playlists";
  
  const DATAPORTABILITY_YOUTUBE_UNLISTED_VIDEOS =
      "https://www.googleapis.com/auth/dataportability.youtube.unlisted_videos";

  public $accessType;
  public $archiveJobs;
  public $authorization;
  public $portabilityArchive;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://dataportability.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://dataportability.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'dataportability';

    $this->accessType = new DataPortability\Resource\AccessType(
        $this,
        $this->serviceName,
        'accessType',
        [
          'methods' => [
            'check' => [
              'path' => 'v1/accessType:check',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->archiveJobs = new DataPortability\Resource\ArchiveJobs(
        $this,
        $this->serviceName,
        'archiveJobs',
        [
          'methods' => [
            'cancel' => [
              'path' => 'v1/{+name}:cancel',
              'httpMethod' => 'POST',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'getPortabilityArchiveState' => [
              'path' => 'v1/{+name}',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'retry' => [
              'path' => 'v1/{+name}:retry',
              'httpMethod' => 'POST',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->authorization = new DataPortability\Resource\Authorization(
        $this,
        $this->serviceName,
        'authorization',
        [
          'methods' => [
            'reset' => [
              'path' => 'v1/authorization:reset',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->portabilityArchive = new DataPortability\Resource\PortabilityArchive(
        $this,
        $this->serviceName,
        'portabilityArchive',
        [
          'methods' => [
            'initiate' => [
              'path' => 'v1/portabilityArchive:initiate',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(DataPortability::class, 'Google_Service_DataPortability');
