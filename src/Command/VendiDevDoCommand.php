<?php

namespace App\Command;

use App\Browser;
use App\OAuthProviderCollection;
use League\OAuth2\Client\Provider\AbstractProvider;
use League\OAuth2\Client\Token\AccessToken;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\HttpFoundation\Request;
use App\WebServer;

#[AsCommand(
    name: 'vendi:dev:do',
)]
class VendiDevDoCommand extends Command
{
    private string $accessToken;
    private string $providerName = 'digitalocean';
    private AbstractProvider $oauthProvider;

    public function __construct(
        private readonly WebServer               $webServer,
        private readonly OAuthProviderCollection $oauthProviderCollection,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('arg1', InputArgument::OPTIONAL, 'Argument description')
            ->addOption('option1', null, InputOption::VALUE_NONE, 'Option description');
    }

    private function getOauthUrl(string $redirectUri): string
    {
        return $this->oauthProvider->getAuthorizationUrl(['redirect_uri' => $redirectUri]);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
//        $this->providerName = $input->getOption('provider');
        $this->oauthProvider = $this->oauthProviderCollection->getByName($this->providerName);
//        $io->note('Authentication required');

        $redirectUri = $this->webServer->getOAuthRedirectUri();
        $url = $this->getOauthUrl($redirectUri);
        $io->ask(sprintf('Press Enter to open %s in your browser...', parse_url($url)['host']));

        $io->writeln($url);

        $browser = new Browser();
        $browser->open($url);
//        Browser::open($url);
//        $callback = function (Request $request) use ($redirectUri) {
//            $code = $request->query->get('code');
//            $accessToken = $this->oauthProvider->getAccessToken('authorization_code', [
//                'code' => $code,
//                'redirect_uri' => $redirectUri
//            ]);
//            $this->setAccessToken($accessToken->getToken());
//        };
//
//        $this->webServer->launch($callback);
//
//        $token = new AccessToken(['access_token' => $this->accessToken]);
//        $user = $this->oauthProvider->getResourceOwner($token);
//
//        $nameMethod = $this->getNameMethod();
//        $io->success('You are successfully connected. Welcome ' . $user->$nameMethod());


        return Command::SUCCESS;
    }

    private function getNameMethod(): string
    {
        switch ($this->providerName) {
            case 'github':
                return 'getNickName';
            case 'google':
                return 'getName';
            default:
                return 'getId';
        }
    }

    private function setAccessToken(string $accessToken): void
    {
        $this->accessToken = $accessToken;
    }
}
