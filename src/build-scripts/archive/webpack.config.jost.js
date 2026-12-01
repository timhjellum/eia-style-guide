const MiniCssExtractPlugin = require('mini-css-extract-plugin')
const CssMinimizerPlugin = require("css-minimizer-webpack-plugin")
//const { CleanWebpackPlugin } = require('clean-webpack-plugin')
const TerserPlugin = require("terser-webpack-plugin")
//const BundleAnalyzerPlugin = require('webpack-bundle-analyzer').BundleAnalyzerPlugin;
//const OptimizeCssAssetsPlugin = require("optimize-css-assets-webpack-plugin")

const path = require('path')

module.exports = {
	mode: 'production',
	devtool: 'source-map',
	entry: './src/build-scripts/jost.js',
	output: {
		path: path.resolve(__dirname, '../../'),
		filename: 'scripts/global.js',
		publicPath: '/global/fonts/'
	},


	module: {
		rules: [{
			test: /\.js$/,
			exclude: /(node_modules)/,
			use: {
				loader: 'babel-loader',
				options: {
					presets: ['@babel/preset-env']
				}
			}
		},
		{
			test: /\.(css)$/,
			use: [MiniCssExtractPlugin.loader, 'css-loader', 'less-loader']
		},
		{
			test: /\.(less)$/,
			use: [MiniCssExtractPlugin.loader, 'css-loader']
		},
		{
			test: /\.(ttf)$/,
			use: [
				{
					loader: 'file-loader',
					options: {
						name: '[name].[ext]',
						outputPath: '/fonts'
					}
				}
			]
		}
		]
	},

	optimization: {
		//minimize: true,
		minimizer: [
			new TerserPlugin({
				terserOptions: {
					parse: {
						ecma: 8
					},
					compress: {
						ecma: 5,
						warnings: false,
						comparisons: false,
						inline: 2
					},
					output: {
						ecma: 5,
						comments: false,
						ascii_only: true
					}
				},
				//sourceMap: shouldUseSourceMap
			}),
			new CssMinimizerPlugin()
		],
		/*
				splitChunks: {
					chunks: 'all',
				},
		*/
	},

	plugins: [
		new MiniCssExtractPlugin({ filename: 'styles/global-jost.css' }),
		//new BundleAnalyzerPlugin({
		//	generateStatsFile: true
		//})
	],
	externals: {
		jquery: "jQuery",
		jqueryui: "jqueryui"
	},
}
