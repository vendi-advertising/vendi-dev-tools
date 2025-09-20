<?php

namespace App\Command;

use App\DTO\VendiServer;
use App\DTO\VendiSite;
use Aws\S3\S3Client as S3ClientAlias;
use SpinupWp\Resources\Site;
use SpinupWp\SpinupWp;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'vendi:dev:thing',
    description: 'Add a short description for your command',
)]
class VendiDevThingCommand extends Command
{
    public function __construct(
        private readonly string $vendiDevSpinupWpApiKey,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
//        $this
//            ->addArgument('arg1', InputArgument::OPTIONAL, 'Argument description')
//            ->addOption('option1', null, InputOption::VALUE_NONE, 'Option description')
//        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);


        $spinupwp = new SpinupWp($this->vendiDevSpinupWpApiKey);
        $servers = $spinupwp->servers->list();

        $serverDtos = VendiServer::createFromResourceCollection($servers);

        $helper = new QuestionHelper();
        $question = new ChoiceQuestion(
            'Which server do you want to use?',
            $serverDtos,
        );

        $question->setErrorMessage('Server %s is invalid.');

        $server = $helper->ask($input, $output, $question);
        $output->writeln('You have just selected: ' . $server);

        $server = $spinupwp->servers->get($server->getServerId());
        $sites = VendiSite::createFromResourceCollection($server->sites());
//        dd($sites[0]);

        $helper = new QuestionHelper();
        $question = new ChoiceQuestion(
            'Which site do you want to use?',
            $sites,
        );
        $question->setErrorMessage('Site %s is invalid.');

        /** @var VendiSite $site */
        $site = $helper->ask($input, $output, $question);
        $output->writeln('You have just selected: ' . $site);

        /** @var Site $ss */
        $ss = $site->getResource();
        dd(
            $ss->backups->storage_provider['region'],
            $ss->backups->storage_provider['bucket'],

        );


        $client = new S3ClientAlias([
            'version' => 'latest',
            'region'  => 'us-east-1',
            'endpoint' => 'https://nyc3.digitaloceanspaces.com',
            'use_path_style_endpoint' => false, // Configures to use subdomain/virtual calling format.
            'credentials' => [
                'key'    => getenv('SPACES_KEY'),
                'secret' => getenv('SPACES_SECRET'),
            ],
        ]);


        return Command::SUCCESS;
    }
}
