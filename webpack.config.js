const path = require('path')
const HtmlWebpackPlugin = require('html-webpack-plugin')
const MiniCssExtractPlugin = require('mini-css-extract-plugin')

// Only this project's pattern folders (never anything inside node_modules)
const PAGE_DIRS = ['base', 'layouts', 'modules', 'states', 'templates', 'themes'].map((dir) =>
	path.resolve(__dirname, dir),
);

const isProduction = process.env.NODE_ENV == 'production';


const stylesHandler = isProduction ? MiniCssExtractPlugin.loader : 'style-loader';

const config = {
	entry: {
		main: './script.js', // style guide frame (template.html)
		home: './home.js', // landing page (index.html)
		builder: './builder.js', // template builder (builder.html)
	},
	output: {
		path: path.resolve(__dirname, 'dist'),
		assetModuleFilename: 'images/[name][ext][query]',
		// Relative paths: the built site works from any folder on any server
		publicPath: 'auto',
		},
	devServer: {
		open: true,
		host: 'localhost',
		hot: true,
		},
	plugins: [
		new HtmlWebpackPlugin({
			template: 'index.html',
			filename: 'index.html',
			chunks: ['home'],
		}),
		new HtmlWebpackPlugin({
			template: 'template.html',
			filename: 'template.html',
			chunks: ['main'],
		}),
		new HtmlWebpackPlugin({
			template: 'builder.html',
			filename: 'builder.html',
			chunks: ['builder'],
		}),
	],
	module: {
		rules: [
			{
				test: /\.(js|jsx)$/i,
				loader: 'babel-loader',
				exclude: [/node_modules/, ...PAGE_DIRS],
			},
			{
				// Pattern pages are HTML fragments; import them as raw strings
				test: /\.html$/i,
				include: PAGE_DIRS,
				type: 'asset/source',
              },
			{
				// "file.css?raw" imports the CSS as a string, to inject into a shadow root
				resourceQuery: /raw/,
				type: 'asset/source',
			},
			{
				test: /\.css$/i,
				resourceQuery: { not: [/raw/] },
				sideEffects: true, // keep CSS imports from packages marked sideEffects:false (e.g. lenis)
				use: [stylesHandler, 'css-loader', 'less-loader'],
      },
		{
				test: /\.less$/i,
				use: [stylesHandler, 'css-loader', 'less-loader'],
			},
				{
				test: /\.(woff2?|ttf|eot)(\?v=\w+)?$/,
				type: 'asset/resource',
				generator: {
                    filename: 'fonts/[name][ext][query]',
					}
			},
			{
				test: /\.(png|jpg|gif|ico|svg)(\?.*)?$/,
				type: 'asset/resource',
				generator: {
					filename: 'images/[name][ext][query]',
				}
	},

			{
				test: /\.(xml|json|webmanifest|txt)/,
				type: 'asset/resource',
				generator: {
					filename: './[name][ext][query]',
					}
				},

	],
	},
};

module.exports = () => {
	if (isProduction) {
		config.mode = 'production';
		config.plugins.push(new MiniCssExtractPlugin());
	} else {
		config.mode = 'development';
	}
	return config;
};
