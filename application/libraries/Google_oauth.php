<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Google Sign-In. Requires a Google Cloud OAuth 2.0 Client ID/Secret
 * (console.cloud.google.com > APIs & Services > Credentials) — that's a
 * per-project vendor step only you can complete. Install the client:
 *   composer require google/apiclient
 * then fill in the client ID/secret below (move them to Setting / .env
 * before deploying, don't hardcode).
 */
class Google_oauth
{
	private $client_id = '';
	private $client_secret = '';
	private $redirect_uri;

	public function __construct()
	{
		$this->redirect_uri = base_url('auth/google/callback');
	}

	public function get_auth_url()
	{
		if (!class_exists('\Google\Client')) {
			throw new Exception('google/apiclient is not installed. Run: composer require google/apiclient');
		}

		$client = new \Google\Client();
		$client->setClientId($this->client_id);
		$client->setClientSecret($this->client_secret);
		$client->setRedirectUri($this->redirect_uri);
		$client->addScope('email');
		$client->addScope('profile');

		return $client->createAuthUrl();
	}

	public function handle_callback($code)
	{
		if (!$code || !class_exists('\Google\Client')) return null;

		$client = new \Google\Client();
		$client->setClientId($this->client_id);
		$client->setClientSecret($this->client_secret);
		$client->setRedirectUri($this->redirect_uri);

		$token = $client->fetchAccessTokenWithAuthCode($code);
		if (empty($token['access_token'])) return null;

		$client->setAccessToken($token);
		$oauth2 = new \Google\Service\Oauth2($client);
		$info = $oauth2->userinfo->get();

		return array(
			'id' => $info->id,
			'email' => $info->email,
			'name' => $info->name,
			'picture' => $info->picture,
		);
	}
}
